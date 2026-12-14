<?php
session_start();

require_once __DIR__ . "/../config.php";

// Admin kontrolü
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch();

if (!$user || $user["role"] !== "admin") {
    header("Location: ../index.php");
    exit;
}

// CSRF koruması
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";

// Yorum silme
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        die("Invalid request.");
    }

    $reviewId = (int) $_POST["delete_id"];

    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$reviewId]);

    header("Location: manage-review.php");
    exit;
}

// Yorumları kitap ve kullanıcı bilgileriyle getir
$stmt = $pdo->query("
    SELECT
        reviews.id,
        reviews.rating,
        reviews.comment,
        reviews.created_at,
        users.name AS user_name,
        books.title AS book_title
    FROM reviews
    LEFT JOIN users ON reviews.user_id = users.id
    LEFT JOIN books ON reviews.book_id = books.id
    ORDER BY reviews.created_at DESC
");

$reviews = $stmt->fetchAll();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Reviews | BookNest</title>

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

    <h2>Manage Reviews</h2>

    <p class="admin-description">
        View and manage reviews submitted by BookNest members.
    </p>

    <section class="admin-management">

        <h3>All Reviews (<?php echo count($reviews); ?>)</h3>

        <div class="admin-table-wrapper">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Member</th>
                        <th>Book</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($reviews as $review): ?>

                        <tr>

                            <td><?php echo e($review["id"]); ?></td>

                            <td><?php echo e($review["user_name"] ?? "Unknown"); ?></td>

                            <td><?php echo e($review["book_title"] ?? "Unknown book"); ?></td>

                            <td>
                                <?php echo e($review["rating"]); ?>/5
                            </td>

                            <td>
                                <?php echo e($review["comment"] ?? "No comment"); ?>
                            </td>

                            <td>
                                <?php echo e($review["created_at"]); ?>
                            </td>

                            <td>

                                <form method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this review?');">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?php echo e($_SESSION["csrf_token"]); ?>">

                                    <input type="hidden"
                                           name="delete_id"
                                           value="<?php echo e($review["id"]); ?>">

                                    <button type="submit" class="admin-delete">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (count($reviews) === 0): ?>

                        <tr>
                            <td colspan="7">No reviews found.</td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

<footer class="admin-footer">
    <p>&copy; 2026 BookNest. All rights reserved.</p>
</footer>

</body>
</html>