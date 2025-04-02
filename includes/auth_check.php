<?php
/**
 * Authentication helpers
 * This file assumes session_bootstrap.php has been included first
 */

// Check if the page requires authentication
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        // Store the current URL to redirect back after login
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        
        // Check if headers have already been sent
        if (!headers_sent()) {
            // Redirect to login
            header('Location: /login.php');
            exit;
        } else {
            // Use JavaScript redirect if headers already sent
            echo '<script>window.location.href = "/login.php";</script>';
            exit;
        }
    }
    
    return true;
}

// Check if the user is an admin
function requireAdmin() {
    // First check if logged in
    requireLogin();
    
    // Then check if admin
    if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
        if (!headers_sent()) {
            header('Location: /index.php');
            exit;
        } else {
            echo '<script>window.location.href = "/index.php";</script>';
            exit;
        }
    }
    
    return true;
}

// Simple function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Simple function to check if user is admin
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
}
