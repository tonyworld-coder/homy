<?php

$conn = new mysqli('localhost', 'root', '', 'homy');

if ($conn->connect_error) {
    die('Database connection error. Please try again later!.');
}

$conn->set_charset('utf8mb4');
