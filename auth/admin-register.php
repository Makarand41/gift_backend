<?php
// auth/admin-register.php

require_once "../config/cors.php";
require_once "../config/db.php";
require_once "../config/session.php";
require_once "../utils/response.php";

// Allow only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, "Invalid request method");
}

// 🔍 CHECK IF ANY ADMIN EXISTS
$checkAdmin = mysqli_query(
    $conn,
    "SELECT u.id 
     FROM users u 
     JOIN roles r ON u.role_id = r.id 
     WHERE r.name = 'ADMIN'
     LIMIT 1"
);

$adminExists = mysqli_num_rows($checkAdmin) > 0;

// 🔒 IF ADMIN EXISTS → ONLY ADMIN CAN CREATE NEW ADMIN
if ($adminExists) {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') {
        jsonResponse(false, "Unauthorized access");
    }
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

$username = trim($data['username'] ?? '');
$name     = trim($data['name'] ?? '');
$email    = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

// Validation
if ($username === '' || $name === '' || $email === '' || $password === '') {
    jsonResponse(false, "All fields are required");
}

// Duplicate email
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if (mysqli_stmt_num_rows($stmt) > 0) {
    jsonResponse(false, "Email already exists");
}
mysqli_stmt_close($stmt);

// Duplicate username
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if (mysqli_stmt_num_rows($stmt) > 0) {
    jsonResponse(false, "Username already exists");
}
mysqli_stmt_close($stmt);

// Hash password
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Get ADMIN role id
$roleSql = "SELECT id FROM roles WHERE name = 'ADMIN' LIMIT 1";
$roleRes = mysqli_query($conn, $roleSql);
$roleRow = mysqli_fetch_assoc($roleRes);
$roleId  = $roleRow['id'] ?? 2;

// Insert admin
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO users (role_id, username, name, email, password)
     VALUES (?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param(
    $stmt,
    "issss",
    $roleId,
    $username,
    $name,
    $email,
    $hashedPassword
);

if (!mysqli_stmt_execute($stmt)) {
    jsonResponse(false, "Admin registration failed");
}

jsonResponse(true, "Admin registered successfully");
