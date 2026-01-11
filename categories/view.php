<?php
// categories/view.php

require_once "../config/cors.php";
require_once "../config/db.php";
require_once "../config/session.php";
require_once "../utils/response.php";

// Must be logged in
if (!isset($_SESSION['user'])) {
    jsonResponse(false, "Unauthorized");
}

// Must be ADMIN
if ($_SESSION['user']['role'] !== 'ADMIN') {
    jsonResponse(false, "Unauthorized");
}

// Only GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, "Invalid request method");
}

// Get id
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    jsonResponse(false, "Invalid category id");
}

// Fetch category
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, name, description FROM categories WHERE id = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$category = mysqli_fetch_assoc($result);

if (!$category) {
    jsonResponse(false, "Category not found");
}

jsonResponse(true, "Category fetched", $category);
