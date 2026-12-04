<?php

function homy_paystack_keys()
{
    $path = __DIR__ . '/../../config/paystack.php';
    $config = is_file($path) ? require $path : [];

    return [
        'secret_key' => trim($config['secret_key'] ?? ''),
        'public_key' => trim($config['public_key'] ?? ''),
    ];
}

function homy_paystack_request($method, $path, $body = null)
{
    $secret = homy_paystack_keys()['secret_key'];
    $ch = curl_init('https://api.paystack.co' . $path);
    $headers = [
        'Authorization: Bearer ' . $secret,
        'Content-Type: application/json',
    ];
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }
    $raw = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($raw === false) {
        return ['status' => false, 'message' => $error ?: 'Could not reach Paystack'];
    }

    $data = json_decode($raw, true);
    return is_array($data) ? $data : ['status' => false, 'message' => 'Unexpected Paystack response'];
}
