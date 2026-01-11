<?php
// products/view.php

require_once "../config/cors.php";
require_once "../config/db.php";
require_once "../config/session.php";
require_once "../utils/response.php";

// Allow only GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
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

// Fetch product with category
$sql = "
    SELECT 
        p.id,
        p.name,
        p.price,
        p.description,
        p.image,
        p.status,
        p.stock,
        p.created_at,
        c.id AS category_id,
        c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$product) {
    jsonResponse(false, "Product not found");
}

jsonResponse(true, "Product fetched successfully", $product);
