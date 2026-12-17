
<?php

session_start();

require_once __DIR__ . "/database/db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}

// Get review ID
$review_id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($review_id <= 0) {
    die("Invalid review ID.");
}

// Find review
$stmt = $pdo->prepare(
    "SELECT * FROM reviews WHERE id = ?"
);

$stmt->execute([$review_id]);

$review = $stmt->fetch();

if (!$review) {
    die("Review not found.");
}

// Check user role
$user_id = (int) $_SESSION["user_id"];
$user_role = $_SESSION["role"] ?? "member";

$is_owner = (int) $review["user_id"] === $user_id;
$is_admin = $user_role === "admin";

// Member can delete own review.
// Admin can delete any review.
if (!$is_owner && !$is_admin) {
    die("You are not allowed to delete this review.");
}

// Delete review
$delete = $pdo->prepare(
    "DELETE FROM reviews WHERE id = ?"
);

$delete->execute([$review_id]);

// Return to book details
header(
    "Location: /a3-book-club/books-detail.php?id=" .
    (int) $review["book_id"]
);

exit;

?>
