<?php
//session_save_path('sessions');

session_start();


// Check for error message
$error_message = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '';
unset($_SESSION['login_error']);

// Set page variables
$page_title = 'Login - CaroCrate';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <h2>Welcome to CaroCrate</h2>
        <p>Please login to continue</p>
        <form id="login-form" action="/controllers/auth_controller.php" method="post">
            <input type="hidden" name="action" value="login">
            <div class="input-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required placeholder="Enter your email">
            </div>
            <div class="input-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required placeholder="Enter your password">
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
        <?php if(!empty($error_message)): ?>
        <div id="error-message" class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        <p>Don't have an account? <a href="/signup.php">Sign up here</a></p>
        <p><a href="/">Back to Homepage</a></p>
    </div>
</body>
</html>
