<?php
// products/list.php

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

// Fetch products with category name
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
    ORDER BY p.created_at DESC
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    jsonResponse(false, "Failed to fetch products");
}

$products = [];

while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

jsonResponse(true, "Products fetched successfully", $products);
