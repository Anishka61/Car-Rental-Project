<?php
// Set the session save path to your custom directory
//session_save_path('../sessions');

// Then start the session
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'CaroCrate'; ?></title>
    <link rel="stylesheet" href="/assets/css/car_website.css">
    <?php if(isset($additional_css)): foreach($additional_css as $css): ?>
    <link rel="stylesheet" href="<?php echo $css; ?>">
    <?php endforeach; endif; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <a href="/" class="logo"><img src="/images/jeep.png" alt="Logo"></a>
        <div class="bx bx-menu" id="menu-icon"></div> 

        <ul class="navbar">
            <li><a href="/">Home</a></li>
            <li><a href="/info.php">Info</a></li>
            <li><a href="#about">About us</a></li>
            <li><a href="/buy.php">Buy</a></li>
            <li><a href="/sell.php">Sell</a></li>
        </ul>
        
        <?php if(isset($_SESSION['user_id'])): ?>
        <div class="user-dropdown" id="user-dropdown">
            <div class="dropdown">
                <button class="dropbtn">
                    <span id="username"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <i class="fa fa-caret-down"></i>
                </button>
                <div class="dropdown-content">
                    <a href="/logout.php" id="logout-btn">Logout</a>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="header-btn" id="auth-links">
            <a href="/signup.php" class="sign-up">Sign Up</a>
            <a href="/login.php" class="sign-in">Log In</a>
        </div>
        <?php endif; ?>
    <?php if(isset($hide_main_title) && $hide_main_title): ?>
    <!-- Main title is hidden in brand pages -->
    <?php endif; ?>
    </header>

<?php if(isset($_SESSION['user_id'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    localStorage.setItem('userInfo', JSON.stringify({
        id: <?php echo json_encode($_SESSION['user_id']); ?>,
        name: <?php echo json_encode($_SESSION['user_name']); ?>,
        email: <?php echo isset($_SESSION['user_email']) ? json_encode($_SESSION['user_email']) : 'null'; ?>,
        isAdmin: <?php echo isset($_SESSION['is_admin']) ? ($_SESSION['is_admin'] ? 'true' : 'false') : 'false'; ?>,
        sessionToken: <?php echo json_encode(session_id()); ?>
    }));
});
</script>
<?php else: ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (localStorage.getItem('userInfo')) {
        localStorage.removeItem('userInfo');
    }
});
</script>
<?php endif; ?>
