<?php
// auth/logout.php
require_once "../config/cors.php";
require_once "../config/session.php";
require_once "../utils/response.php";

// Destroy session
session_unset();
session_destroy();

jsonResponse(true, "Logged out successfully");
