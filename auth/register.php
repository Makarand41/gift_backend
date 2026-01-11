<?php
// auth/register.php

require_once "../config/cors.php";
require_once "../config/db.php";
require_once "../config/session.php";
require_once "../utils/response.php";

// Allow only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, "Invalid request method");
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

$username = trim($data['username'] ?? '');
$name     = trim($data['name'] ?? '');
$email    = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

// Basic validation
if ($username === '' || $name === '' || $email === '' || $password === '') {
    jsonResponse(false, "All fields are required");
}

/* -------------------------------
   Check duplicate EMAIL
-------------------------------- */
$emailSql = "SELECT id FROM users WHERE email = ?";
$stmt = mysqli_prepare($conn, $emailSql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    jsonResponse(false, "Email already registered");
}
mysqli_stmt_close($stmt);

/* -------------------------------
   Check duplicate USERNAME
-------------------------------- */
$userSql = "SELECT id FROM users WHERE username = ?";
$stmt = mysqli_prepare($conn, $userSql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    jsonResponse(false, "Username already taken");
}
mysqli_stmt_close($stmt);

/* -------------------------------
   Hash password
-------------------------------- */
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

/* -------------------------------
   Get USER role id (default)
-------------------------------- */
$roleSql = "SELECT id FROM roles WHERE name = 'USER' LIMIT 1";
$roleRes = mysqli_query($conn, $roleSql);
$roleRow = mysqli_fetch_assoc($roleRes);
$roleId  = $roleRow['id'] ?? 1;

/* -------------------------------
   Insert user
-------------------------------- */
$insertSql = "
    INSERT INTO users (role_id, username, name, email, password)
    VALUES (?, ?, ?, ?, ?)
";

$stmt = mysqli_prepare($conn, $insertSql);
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
    jsonResponse(false, "Registration failed");
}

$userId = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

/* -------------------------------
   Auto login after register
-------------------------------- */
$_SESSION['user'] = [
    "id"       => $userId,
    "username" => $username,
    "name"     => $name,
    "email"    => $email,
    "role"     => "USER"
];

// ✅ IMPORTANT: initialize inactivity timer
$_SESSION['last_activity'] = time();

jsonResponse(true, "Registration successful", [
    "id"       => $userId,
    "username" => $username,
    "name"     => $name,
    "email"    => $email
]);
