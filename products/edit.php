<?php
// products/edit.php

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

// Read form-data
$id          = intval($_POST['id'] ?? 0);
$category_id = intval($_POST['category_id'] ?? 0);
$name        = trim($_POST['name'] ?? '');
$price       = floatval($_POST['price'] ?? 0);
$description = trim($_POST['description'] ?? '');
$stock       = intval($_POST['stock'] ?? 0);
$status      = $_POST['status'] ?? 'ACTIVE';

// Validation
if ($id <= 0 || $category_id <= 0 || $name === '' || $price <= 0) {
    jsonResponse(false, "Invalid input data");
}

/* ---------------- FETCH OLD PRODUCT ---------------- */
$stmt = mysqli_prepare($conn, "SELECT image FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$product) {
    jsonResponse(false, "Product not found");
}

$oldImage = $product['image'];

/* ---------------- IMAGE REPLACE ---------------- */
$newImageName = $oldImage;

if (!empty($_FILES['image']['name'])) {

    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $fileType = $_FILES['image']['type'];

    if (!in_array($fileType, $allowedTypes)) {
        jsonResponse(false, "Only JPG, PNG, WEBP images allowed");
    }

    // Delete old image if exists
    if ($oldImage) {
        $oldPath = "../uploads/products/" . $oldImage;
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    // Save new image
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $newImageName = uniqid("prod_") . "." . $ext;
    $uploadPath = "../uploads/products/" . $newImageName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
        jsonResponse(false, "Image upload failed");
    }
}

/* ---------------- UPDATE PRODUCT ---------------- */
$stmt = mysqli_prepare(
    $conn,
    "UPDATE products 
     SET category_id = ?, name = ?, price = ?, description = ?, image = ?, status = ?, stock = ?
     WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "isdsssii",
    $category_id,
    $name,
    $price,
    $description,
    $newImageName,
    $status,
    $stock,
    $id
);

if (!mysqli_stmt_execute($stmt)) {
    jsonResponse(false, "Failed to update product");
}

mysqli_stmt_close($stmt);

jsonResponse(true, "Product updated successfully");
