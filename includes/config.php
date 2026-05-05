<?php
// Database Configuration
define('DB_HOST', 'sql104.infinityfree.com');
define('DB_USER', 'if0_41477544');
define('DB_PASS', 'sentinalprime03'); // Update with your database password
define('DB_NAME', 'if0_41477544_movie_booking_db');

// Error Reporting (Enable for Dev, Disable for Prod)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Establish Database Connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set Charset
$conn->set_charset("utf8mb4");

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base URL
if ($_SERVER['SERVER_NAME'] == 'localhost') {
    define('BASE_URL', 'http://localhost/MovieBook_Pro/');
} else {
    define('BASE_URL', 'https://moviebook-pro.wuaze.com/');
}

?>
