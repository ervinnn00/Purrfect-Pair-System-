<?php
include 'db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_admin = isset($_SESSION['admin_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Purrfect Pair | <?php echo ucwords(str_replace('_', ' ', $active_page ?? 'Home')); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css" />
    <script src="script.js" defer></script>
</head>
<body>

<header class="header">
    <nav class="navbar">
        <div class="logo">
            <a href="wall.php" style="color: #ff6f61; text-decoration: none;">
                🐾 The Purrfect Pair
            </a>
        </div>
        <ul class="nav-links">
           
           
            <?php if (!$is_admin): ?>
                <!-- PUBLIC LINKS -->
                <li><a href="index.php" class="<?= ($active_page ?? '') === 'home' ? 'active' : '' ?>">Home</a></li>

                <li><a href="check_status.php" class="<?= ($active_page ?? '') === 'check status' ? 'active' : '' ?>">Check Status</a></li>
                <li><a href="register_form.php" class="<?= ($active_page ?? '') === 'register' ? 'active' : '' ?>">Adopt Now</a></li>
                <li><a href="help.php" class="<?= ($active_page ?? '') === 'help' ? 'active' : '' ?>">How to Help</a></li>
                <li><a href="about.php" class="<?= ($active_page ?? '') === 'about' ? 'active' : '' ?>">About Us</a></li>
            <?php endif; ?>
           
           
           
            <?php if ($is_admin): ?>
                <!-- ADMIN LINKS -->
                 
                <li><a href="pets.php" class="<?= ($active_page ?? '') === 'admin' ? 'active' : '' ?>">Manage Pets</a></li>
                <li><a href="admin_requests.php" class="<?= ($active_page ?? '') === 'admin_requests' ? 'active' : '' ?>">Manage Requests</a></li>
                <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>)</a></li>
            <?php else: ?>
                <!-- Public/Login Link -->
                <li><a href="login.php" class="<?= ($active_page ?? '') === 'login' ? 'active' : '' ?>">Admin Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>