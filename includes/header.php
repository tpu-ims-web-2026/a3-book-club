
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
?>

<header class="header">
    <div class="header-container">

        <a href="index.php" class="logo">BookNest</a>

        <nav class="nav">
            <a href="index.php">Home</a>
            <a href="books.php">Books</a>
            <a href="club.php">Our Club</a>

            <?php if ($isLoggedIn): ?>
                <a href="profile.php">My Profile</a>
                <a href="includes/auth.php?logout=1">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>

    </div>
</header>
