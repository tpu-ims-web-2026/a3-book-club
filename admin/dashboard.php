<?php
session_start();

require_once __DIR__ . "/../config.php";

// Kullanıcı giriş yapmış mı?
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

// Kullanıcının admin olup olmadığını kontrol et
$stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch();

if (!$user || $user["role"] !== "admin") {
    header("Location: ../index.php");
    exit;
}

// Veritabanından toplam sayıları al
$bookCount = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$reviewCount = $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | BookNest</title>

    <link rel="stylesheet" href="../css/admin.css">
</head>

<body class="admin-body">

    <header class="admin-header">

        <h1>BookNest Admin Panel</h1>

        <nav class="admin-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="manage-books.php">Manage Books</a>
            <a href="manage-review.php">Manage Reviews</a>
            <a href="../index.php">Back to Website</a>
        </nav>

    </header>

    <main class="admin-main">

        <h2>Dashboard</h2>

        <p class="admin-description">
            Welcome to the BookNest administration panel.
        </p>

        <section class="admin-stats">

            <div class="admin-card">
                <h3>Total Books</h3>
                <p><?php echo $bookCount; ?></p>
            </div>

            <div class="admin-card">
                <h3>Total Members</h3>
                <p><?php echo $userCount; ?></p>
            </div>

            <div class="admin-card">
                <h3>Total Reviews</h3>
                <p><?php echo $reviewCount; ?></p>
            </div>

        </section>

        <section class="admin-management">

            <h3>Management</h3>

            <a class="admin-button" href="manage-books.php">
                Manage Books
            </a>

            <a class="admin-button" href="manage-review.php">
                Manage Reviews
            </a>

        </section>

    </main>

    <footer class="admin-footer">
        <p>&copy; 2026 BookNest. All rights reserved.</p>
    </footer>

</body>
</html>