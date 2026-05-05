<?php

// Check if user is logged in
function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "pages/login.php");
        exit();
    }
}

// Check if user is admin
function is_admin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: " . BASE_URL . "index.php"); // Redirect to home if not admin
        exit();
    }
}

// Redirect if already logged in (for login/register pages)
function redirect_if_logged_in() {
    if (isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "index.php");
        exit();
    }
}

// Format currency
function format_currency($amount) {
    return "$" . number_format($amount, 2);
}

// Sanitize input
function sanitize($conn, $input) {
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($input)));
}

// Get user age
function get_age($dob) {
    $dobDate = new DateTime($dob);
    $now = new DateTime();
    $age = $now->diff($dobDate);
    return $age->y;
}

// Check for discount eligibility
function is_eligible_for_discount($dob) {
    return get_age($dob) < 18;
}

?>
