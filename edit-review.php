
<?php

session_start();

require_once __DIR__ . "/database/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}

$review_id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$message = "";

// Get review
$stmt = $pdo->prepare(
    "SELECT * FROM reviews WHERE id = ?"
);
$stmt->execute([$review_id]);

$review = $stmt->fetch();

if (!$review) {
    die("Review not found.");
}

// Check ownership
$is_owner = (int) $review["user_id"] === (int) $_SESSION["user_id"];

if (!$is_owner) {
    die("You can only edit your own review.");
}

// Update review
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $rating = (int) ($_POST["rating"] ?? 0);
    $comment = trim($_POST["comment"] ?? "");

    if ($rating < 1 || $rating > 5) {

        $message = "Please select a rating between 1 and 5.";

    } elseif ($comment === "") {

        $message = "Please write a review.";

    } else {

        $update = $pdo->prepare(
            "UPDATE reviews
             SET rating = ?, comment = ?
             WHERE id = ? AND user_id = ?"
        );

        $update->execute([
            $rating,
            $comment,
            $review_id,
            $_SESSION["user_id"]
        ]);

        header("Location: /a3-book-club/books-detail.php?id=" . $review["book_id"]);
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Review | BookNest</title>
    <link rel="stylesheet" href="css/books-detail.css">
</head>

<body>

<main>

    <section class="add-review-section">

        <h2>Edit Your Review</h2>

        <?php if ($message !== ""): ?>
            <p class="review-notice">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label for="rating">Your Rating</label>

            <select name="rating" id="rating" required>
                <option value="1" <?= $review["rating"] == 1 ? "selected" : "" ?>>1 Star</option>
                <option value="2" <?= $review["rating"] == 2 ? "selected" : "" ?>>2 Stars</option>
                <option value="3" <?= $review["rating"] == 3 ? "selected" : "" ?>>3 Stars</option>
                <option value="4" <?= $review["rating"] == 4 ? "selected" : "" ?>>4 Stars</option>
                <option value="5" <?= $review["rating"] == 5 ? "selected" : "" ?>>5 Stars</option>
            </select>

            <label for="comment">Your Review</label>

            <textarea
                name="comment"
                id="comment"
                required
            ><?= htmlspecialchars($review["comment"]) ?></textarea>

            <button type="submit" class="submit-btn">
                Update Review
            </button>

        </form>

    </section>

</main>

</body>
</html>
