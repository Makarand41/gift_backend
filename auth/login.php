<?php
// auth/login.php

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

$identifier = trim($data['identifier'] ?? '');
$password   = $data['password'] ?? '';

if ($identifier === '' || $password === '') {
    jsonResponse(false, "Username/Email and password are required");
}

// Decide login type
$whereField = (strpos($identifier, '@') !== false) ? "u.email" : "u.username";

// Fetch user
$sql = "
    SELECT u.id, u.username, u.name, u.email, u.password, r.name AS role
    FROM users u
    LEFT JOIN roles r ON u.role_id = r.id
    WHERE $whereField = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $identifier);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Invalid credentials
if (!$user || !password_verify($password, $user['password'])) {
    jsonResponse(false, "Invalid credentials");
}

// 🔐 Set session user
$_SESSION['user'] = [
    "id"       => $user['id'],
    "username" => $user['username'],
    "name"     => $user['name'],
    "email"    => $user['email'],
    "role"     => $user['role'] ?? 'USER'
];

// ✅ IMPORTANT: reset inactivity timer on login
$_SESSION['last_activity'] = time();

// Remove password before sending response
unset($user['password']);

jsonResponse(true, "Login successful", $user);
