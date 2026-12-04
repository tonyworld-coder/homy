<?php

function homy_app_config()
{
    static $config = null;
    if ($config === null) {
        $path = __DIR__ . '/../config/app.php';
        $config = is_file($path) ? require $path : [];
    }
    return $config;
}

function homy_base_url()
{
    $configured = trim(homy_app_config()['base_url'] ?? '');
    if ($configured !== '') {
        return rtrim($configured, '/');
    }

    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = $_SERVER['SCRIPT_NAME'] ?? '';

    if (preg_match('#^(/homy)(/|$)#', $script)) {
        return $scheme . '://' . $host . '/homy';
    }

    return $scheme . '://' . $host;
}

function homy_url($path = '')
{
    return homy_base_url() . '/' . ltrim($path, '/');
}

function homy_mail($to, $subject, $body)
{
    $config = homy_app_config();
    $from = $config['from_email'] ?? 'noreply@homy.com';
    $host = trim($config['smtp_host'] ?? '');

    if ($host === '') {
        $headers = "From: Homy <{$from}>\r\nContent-Type: text/plain; charset=UTF-8\r\n";
        return @mail($to, $subject, $body, $headers);
    }

    $port = (int) ($config['smtp_port'] ?? 587);
    $socket = @stream_socket_client("tcp://{$host}:{$port}", $errno, $errstr, 15);
    if (!$socket) {
        return false;
    }

    $read = function () use ($socket) {
        $data = '';
        while ($line = fgets($socket, 515)) {
            $data .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }
        return $data;
    };
    $send = function ($command) use ($socket, $read) {
        fwrite($socket, $command . "\r\n");
        return $read();
    };

    $read();
    $send('EHLO homy');
    if ($port === 587) {
        $send('STARTTLS');
        stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
        $send('EHLO homy');
    }
    $user = $config['smtp_user'] ?? '';
    $pass = $config['smtp_pass'] ?? '';
    if ($user !== '') {
        $send('AUTH LOGIN');
        $send(base64_encode($user));
        $send(base64_encode($pass));
    }
    $send('MAIL FROM:<' . $from . '>');
    $send('RCPT TO:<' . $to . '>');
    $send('DATA');
    fwrite($socket, "Subject: {$subject}\r\nFrom: Homy <{$from}>\r\nTo: <{$to}>\r\nContent-Type: text/plain; charset=UTF-8\r\n\r\n{$body}\r\n.\r\n");
    $result = $read();
    $send('QUIT');
    fclose($socket);

    return substr($result, 0, 3) === '250';
}
