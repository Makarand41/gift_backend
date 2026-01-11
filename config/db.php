<?php
// config/db.php

$host = "localhost";
$user = "root";
$pass = "root";
$db   = "giftoria_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Database connection failed"
    ]);
    exit;
}
