<?php
require_once "../config/cors.php";
require_once "../config/db.php";
require_once "../config/session.php";
require_once "../utils/response.php";

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    jsonResponse(false, "Invalid request method");
}

// 🔒 ADMIN CHECK
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') {
    jsonResponse(false, "Unauthorized access");
}

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    jsonResponse(false, "Invalid category id");
}

// Optional safety: prevent delete if products exist (can enable later)
/*
$check = mysqli_query($conn, "SELECT id FROM products WHERE category_id = $id LIMIT 1");
if (mysqli_num_rows($check) > 0) {
    jsonResponse(false, "Cannot delete category with products");
}
*/

$stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (!mysqli_stmt_execute($stmt)) {
    jsonResponse(false, "Failed to delete category");
}

jsonResponse(true, "Category deleted successfully");
