<?php
// users/me.php

require_once "../config/cors.php";
require_once "../config/session.php";
require_once "../utils/response.php";

// If session exists but user not set (logged out or expired)
if (!isset($_SESSION['user'])) {
    jsonResponse(false, "Not authenticated");
}

// Session is valid
jsonResponse(true, "User authenticated", $_SESSION['user']);
