<?php
require_once '../includes/session_config.php';
require_once '../models/user_model.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    // Login action
    if ($action === 'login') {
        $email = isset($_POST['email']) ? $_POST['email'] : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        
        // Basic validation
        if (empty($email) || empty($password)) {
            $_SESSION['login_error'] = 'Please fill in all fields';
            header('Location: /login.php');
            exit;
        }
        
        // Authenticate user
        $user_model = new UserModel();
        $user = $user_model->login($email, $password);
        
        if ($user) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['is_admin'] = $user['is_admin'];
            
            // Redirect to previous page or home
            $redirect = isset($_SESSION['redirect_url']) ? $_SESSION['redirect_url'] : '/index.php';
            unset($_SESSION['redirect_url']);
            header('Location: ' . $redirect);
            exit;
        } else {
            $_SESSION['login_error'] = 'Invalid email or password';
            header('Location: /login.php');
            exit;
        }
    }
 // Signup action
    if ($action === 'signup') {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Basic validation
        if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
            $_SESSION['signup_error'] = 'Please fill in all fields';
            header('Location: /signup.php');
            exit;
        }
        
        if ($password !== $confirm_password) {
            $_SESSION['signup_error'] = 'Passwords do not match';
            header('Location: /signup.php');
            exit;
        }
        
        // Create user
        $user_model = new UserModel();
        $result = $user_model->create($name, $email, $password);
        
        if ($result) {
            // Log the user in automatically
            $user = $user_model->login($email, $password);
            
            if ($user) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['is_admin'] = $user['is_admin'];
                
                // Redirect to home page
                header('Location: /index.php');
                exit;
            } else {
                // Redirect to login page
                $_SESSION['login_error'] = 'Registration successful. Please log in.';
                header('Location: /login.php');
                exit;
            }
        } else {
            $_SESSION['signup_error'] = 'Email already exists or registration failed';
            header('Location: /signup.php');
            exit;
        }
    }
    
    // More actions (signup, update profile, etc.)
}


// If directly accessed without POST
header('Location: /index.php');
exit;
