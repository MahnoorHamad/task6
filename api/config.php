<?php
// conf
define('DB_HOST', 'localhost');
define('DB_NAME', 'rbac_api');
define('DB_USER', 'root');
define('DB_PASS', '');

// Session settings
define('SESSION_IDLE_TTL', 1800); // 30 minutes

// CORS (adjust for production)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// JSON response
header('Content-Type: application/json; charset=utf-8');

// Start session safely
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();

// Idle timeout
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_IDLE_TTL)) {
    session_unset();
    session_destroy();
    session_start();
}
$_SESSION['last_activity'] = time();
