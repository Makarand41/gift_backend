<?php
define('PING_REQUEST', true);

require_once "../config/cors.php";
require_once "../config/session.php";
require_once "../utils/response.php";

if (!isset($_SESSION['user'])) {
    jsonResponse(false, "Not authenticated");
}

if ($_SESSION['user']['role'] !== 'ADMIN') {
    jsonResponse(false, "Unauthorized");
}

jsonResponse(true, "Session active");
