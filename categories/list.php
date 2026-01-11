<?php
require_once "../config/cors.php";
require_once "../config/db.php";
require_once "../utils/response.php";

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, "Invalid request method");
}

$result = mysqli_query($conn, "SELECT id, name, description FROM categories ORDER BY id DESC");

$categories = [];
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}

jsonResponse(true, "Categories fetched", $categories);
