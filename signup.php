<?php
require_once 'includes/session_config.php';

// Check if already logged in
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

// Check for error message
$error_message = isset($_SESSION['signup_error']) ? $_SESSION['signup_error'] : '';
unset($_SESSION['signup_error']);

// Set page variables
$page_title = 'Sign Up - CaroCrate';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="/css/signup.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="signup-container">
        <h2>Sign Up for CaroCrate</h2>
        <form id="signup-form" action="/controllers/auth_controller.php" method="post">
            <input type="hidden" name="action" value="signup">
            <div class="input-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" required placeholder="Enter your full name">
            </div>
            <div class="input-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required placeholder="Enter your email">
            </div>
            <div class="input-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required placeholder="Create a password">
            </div>
            <div class="input-group">
                <label for="confirm-password">Confirm Password:</label>
                <input type="password" id="confirm-password" name="confirm_password" required placeholder="Confirm your password">
            </div>
            <button type="submit" class="btn">Sign Up</button>
        </form>
        <?php if(!empty($error_message)): ?>
        <div id="error-message" class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        <p>Already have an account? <a href="/login.php">Login here</a></p>
        <p><a href="/">Back to Homepage</a></p>
    </div>
</body>
</html>
