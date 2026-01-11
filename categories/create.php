<?php
// categories/create.php

require_once "../config/cors.php";
require_once "../config/db.php";
require_once "../config/session.php";
require_once "../utils/response.php";

// 🔒 Must be logged in
if (!isset($_SESSION['user'])) {
    jsonResponse(false, "Unauthorized access");
}

// 🔒 Must be ADMIN
if ($_SESSION['user']['role'] !== 'ADMIN') {
    jsonResponse(false, "Unauthorized access");
}

// Allow only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, "Invalid request method");
}

// ✅ READ JSON INPUT
$data = json_decode(file_get_contents("php://input"), true);

$name = trim($data['name'] ?? '');
$description = trim($data['description'] ?? '');

// Validate
if ($name === '') {
    jsonResponse(false, "Category name is required");
}

// Insert
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO categories (name, description) VALUES (?, ?)"
);

mysqli_stmt_bind_param($stmt, "ss", $name, $description);

if (!mysqli_stmt_execute($stmt)) {
    jsonResponse(false, "Failed to add category");
}

jsonResponse(true, "Category added successfully");
