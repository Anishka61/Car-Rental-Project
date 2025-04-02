<?php
/**
 * Global session configuration
 * This file should be included once at the beginning of each PHP file
 */

// Only configure and start a session if one isn't already active
if (session_status() === PHP_SESSION_NONE) {
    // Define custom session path
       
    // Start the session
    session_start();
}

/**
 * Authentication functions - available once session is started
 */

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function is_admin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
}

// Require login for protected pages
function require_login() {
    if (!is_logged_in()) {
        // Store current URL for redirect after login
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        
        // Redirect to login page
        if (!headers_sent()) {
            header('Location: /login.php');
            exit;
        } else {
            echo '<script>window.location.href = "/login.php";</script>';
            exit;
        }
    }
}

// Require admin privileges
function require_admin() {
    require_login(); // First make sure user is logged in
    
    if (!is_admin()) {
        if (!headers_sent()) {
            header('Location: /index.php');
            exit;
        } else {
            echo '<script>window.location.href = "/index.php";</script>';
            exit;
        }
    }
}
