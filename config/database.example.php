<?php

$conn = new mysqli('localhost', 'database_user', 'database_password', 'homy');

if ($conn->connect_error) {
    die('Database connection error. Please try again later!.');
}

$conn->set_charset('utf8mb4');
