<?php
// config/session.php

if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => 'localhost',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

$INACTIVITY_LIMIT = 300; // 5 minutes

/* -------------------------------------------------
   ⏱️ Inactivity timeout
   ONLY if user session exists
--------------------------------------------------*/
if (isset($_SESSION['user'], $_SESSION['last_activity'])) {

    if (time() - $_SESSION['last_activity'] > $INACTIVITY_LIMIT) {

        session_unset();
        session_destroy();

        http_response_code(401);
        echo json_encode([
            "status" => false,
            "message" => "Session expired due to inactivity"
        ]);
        exit;
    }
}

/* -------------------------------------------------
   🔑 Update activity time
   - Only if user exists
   - Skip ping requests
--------------------------------------------------*/
if (
    isset($_SESSION['user']) &&
    !defined('PING_REQUEST')
) {
    $_SESSION['last_activity'] = time();
}
