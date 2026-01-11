<?php
// categories/update.php

require_once "../config/cors.php";
require_once "../config/db.php";
require_once "../config/session.php";
require_once "../utils/response.php";

// 🔒 Must be logged in
if (!isset($_SESSION['user'])) {
    jsonResponse(false, "Unauthorized");
}

// 🔒 Must be ADMIN
if ($_SESSION['user']['role'] !== 'ADMIN') {
    jsonResponse(false, "Unauthorized");
}

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, "Invalid request method");
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

$id          = intval($data['id'] ?? 0);
$name        = trim($data['name'] ?? '');
$description = trim($data['description'] ?? '');

// Validation
if ($id <= 0) {
    jsonResponse(false, "Invalid category ID");
}

if ($name === '') {
    jsonResponse(false, "Category name is required");
}

// Update query
$stmt = mysqli_prepare(
    $conn,
    "UPDATE categories SET name = ?, description = ? WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "ssi", $name, $description, $id);

if (!mysqli_stmt_execute($stmt)) {
    jsonResponse(false, "Failed to update category");
}

jsonResponse(true, "Category updated successfully");
