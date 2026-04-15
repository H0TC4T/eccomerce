<?php
// Include database connection
include 'db.php';

// Start the session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if the user is logged in
 *
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if the user has a specific role
 *
 * @param string $role
 * @return bool
 */
function hasRole($role) {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

/**
 * Redirect to login page if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../login.php");
        exit;
    }
}

/**
 * Redirect to role-specific dashboard
 */
function redirectToDashboard() {
    if (isLoggedIn()) {
        $role = $_SESSION['role'];
        header("Location: $role/dashboard.php");
        exit;
    }
}

/**
 * Sanitize user input to prevent SQL injection and XSS
 *
 * @param string $data
 * @return string
 */
function sanitizeInput($data) {
    global $conn; // Use the database connection
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $conn->real_escape_string($data);
}

/**
 * Get the current user's information
 *
 * @return array|null
 */
function getCurrentUser() {
    global $conn;

    if (!isLoggedIn()) {
        return null;
    }

    $user_id = $_SESSION['user_id'];
    $result = $conn->query("SELECT * FROM users WHERE id = $user_id");

    return $result->fetch_assoc();
}

/**
 * Format currency
 *
 * @param float $amount
 * @return string
 */
function formatCurrency($amount) {
    return "$" . number_format($amount, 2);
}

/**
 * Log out the user
 */
function logout() {
    session_destroy();
    header("Location: ../login.php");
    exit;
}
?>
