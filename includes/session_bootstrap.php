<?php
/**
 * Session Bootstrap - Initialize sessions with proper settings
 * Include this file at the very beginning of each page before any output
 */

// Define custom session path that we control


// Set session parameters
ini_set('session.gc_probability', 1);
ini_set('session.gc_divisor', 100);
ini_set('session.gc_maxlifetime', 1440);
ini_set('session.use_strict_mode', 1);
ini_set('session.use_cookies', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_httponly', 1);

// Set session cookie parameters
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => false,
    'httponly' => true
]);

// Now start the session if it's not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
