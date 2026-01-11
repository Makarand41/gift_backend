<?php
// products/delete.php

require_once "../config/cors.php";
require_once "../config/db.php";
require_once "../config/session.php";
require_once "../utils/response.php";

// Allow only DELETE
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    jsonResponse(false, "Invalid request method");
}

// 🔒 Admin check
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') {
    jsonResponse(false, "Unauthorized access");
}

// Get product ID
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    jsonResponse(false, "Invalid product id");
}

/* ---------------- FETCH IMAGE ---------------- */
$stmt = mysqli_prepare($conn, "SELECT image FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$product) {
    jsonResponse(false, "Product not found");
}

/* ---------------- DELETE IMAGE ---------------- */
if (!empty($product['image'])) {
    $imagePath = "../uploads/products/" . $product['image'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}

/* ---------------- DELETE PRODUCT ---------------- */
$stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (!mysqli_stmt_execute($stmt)) {
    jsonResponse(false, "Failed to delete product");
}

mysqli_stmt_close($stmt);

jsonResponse(true, "Product deleted successfully");
