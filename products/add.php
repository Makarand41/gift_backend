<?php
// products/add.php

require_once "../config/cors.php";
require_once "../config/db.php";
require_once "../config/session.php";
require_once "../utils/response.php";

// Only POST allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, "Invalid request method");
}

// 🔒 Admin check
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') {
    jsonResponse(false, "Unauthorized access");
}

// Read form-data (NOT JSON)
$category_id = intval($_POST['category_id'] ?? 0);
$name        = trim($_POST['name'] ?? '');
$price       = floatval($_POST['price'] ?? 0);
$description = trim($_POST['description'] ?? '');
$stock       = intval($_POST['stock'] ?? 0);

// Validation
if ($category_id <= 0 || $name === '' || $price <= 0) {
    jsonResponse(false, "Category, product name and price are required");
}

// Check category exists
$catStmt = mysqli_prepare($conn, "SELECT id FROM categories WHERE id = ?");
mysqli_stmt_bind_param($catStmt, "i", $category_id);
mysqli_stmt_execute($catStmt);
mysqli_stmt_store_result($catStmt);

if (mysqli_stmt_num_rows($catStmt) === 0) {
    jsonResponse(false, "Invalid category");
}
mysqli_stmt_close($catStmt);

/* ---------------- IMAGE UPLOAD ---------------- */
$imageName = null;

if (!empty($_FILES['image']['name'])) {

    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $fileType = $_FILES['image']['type'];

    if (!in_array($fileType, $allowedTypes)) {
        jsonResponse(false, "Only JPG, PNG, WEBP images allowed");
    }

    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $imageName = uniqid("prod_") . "." . $ext;

    $uploadPath = "../uploads/products/" . $imageName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
        jsonResponse(false, "Image upload failed");
    }
}

// Defaults
$status = "ACTIVE";

// Insert product
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO products (category_id, name, price, description, image, status, stock)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "isdsssi",
    $category_id,
    $name,
    $price,
    $description,
    $imageName,
    $status,
    $stock
);

if (!mysqli_stmt_execute($stmt)) {
    jsonResponse(false, "Failed to add product");
}

$productId = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

jsonResponse(true, "Product added successfully", [
    "id" => $productId
]);
