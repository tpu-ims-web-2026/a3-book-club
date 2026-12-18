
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

        header("Location: lseif ($comment === "") {
            $review_message = "Please write a review.";

        } else {

            $check = $pdo->prepare(
                "SELECT id FROM reviews WHERE user_id = ? AND book_id = ?"
            );

            $check->execute([$_SESSION["user_id"], $book_id]);

            if ($check->fetch()) {
                $review_message = "You have already reviewed this book.";

            } else {

                $insert = $pdo->prepare(
                    "INSERT INTO reviews (user_id, book_id, rating, comment)
                     VALUES (?, ?, ?, ?)"
                );

                $insert->execute([
                    $_SESSION["user_id"],
                    $book_id,
                    $rating,
                    $comment
                ]);

                header("Location: books-detail.php?id=" . $book_id);
                exit;
            }
        }
    }
}

// GET AVERAGE RATING
$average_rating = 0;
$total_reviews = 0;

if ($book) {

    $rating_stmt = $pdo->prepare(
        "SELECT AVG(rating) AS average_rating,
                COUNT(*) AS total_reviews
         FROM reviews
         WHERE book_id = ?"
    );

    $rating_stmt->execute([$book_id]);
    $rating_data = $rating_stmt->fetch();

    $average_rating = (float) ($rating_data["average_rating"] ?? 0);
    $total_reviews = (int) ($rating_data["total_reviews"] ?? 0);
}

// GET MEMBER REVIEWS
$reviews = [];

if ($book) {

    $review_stmt = $pdo->prepare(
        "SELECT reviews.*, users.name AS member_name
         FROM reviews
         INNER JOIN users ON reviews.user_id = users.id
         WHERE reviews.book_id = ?
         ORDER BY reviews.created_at DESC"
    );

    $review_stmt->execute([$book_id]);
    $reviews = $review_stmt->fetchAll();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Details | BookNest</title>
    <link rel="stylesheet" href="css/books-detail.css">
</head>

<body>

<?php if ($book): ?>

<main>

    <div class="back-link">
        <a href="books.php">← Back to Books</a>
    </div>

    <section class="book-detail">

        <div class="book-cover">
            <?php if (!empty($book["cover_image"])): ?>
                <img
                    src="<?= htmlspecialchars($book["cover_image"]) ?>"
                    alt="<?= htmlspecialchars($book["title"]) ?>"
                >
            <?php endif; ?>
        </div>

        <div class="book-info">

            <p class="section-label">BOOK DETAILS</p>

            <h1><?= htmlspecialchars($book["title"]) ?></h1>

            <p class="author">
                By <?= htmlspecialchars($book["author"]) ?>
            </p>

            <p class="description">
                <?= nl2br(htmlspecialchars($book["description"] ?? "")) ?>
            </p>

            <div class="book-meta">
                <p>
                    <strong>Category:</strong>
                    <?= htmlspecialchars($book["category"] ?? "Not specified") ?>
                </p>
            </div>

        </div>

    </section>

    <!-- RATING SECTION -->

    <section class="rating-section">

        <h2>Book Rating</h2>

        <div class="rating-summary">

            <div class="average-rating">

                <span class="rating-number">
                    <?= $total_reviews > 0
                        ? number_format($average_rating, 1)
                        : "—" ?>
                </span>

                <div class="stars">
                    <?php
                    $rounded_rating = (int) round($average_rating);
                    echo str_repeat("★", $rounded_rating);
                    echo str_repeat("☆", 5 - $rounded_rating);
                    ?>
                </div>

                <p>Average Rating</p>

            </div>

            <div class="review-count">
                <h3><?= $total_reviews ?></h3>
                <p>Total Reviews</p>
            </div>

        </div>

    </section>

    <!-- MEMBER REVIEWS -->

    <section class="reviews-section">

        <div class="section-header">
            <h2>Member Reviews</h2>
        </div>

        <?php if (!empty($reviews)): ?>

            <?php foreach ($reviews as $review): ?>

                <?php
                $is_owner = isset($_SESSION["user_id"]) &&
                    (int) $_SESSION["user_id"] === (int) $review["user_id"];

                $is_admin = ($_SESSION["role"] ?? "member") === "admin";
                ?>

                <div class="review-card">

                    <div class="review-header">

                        <div class="member-info">

                            <h3>
                                <?= htmlspecialchars($review["member_name"]) ?>
                            </h3>

                            <span class="member-label">
                                Community Member
                            </span>

                        </div>

                        <div class="stars">
                            <?= str_repeat("★", (int) $review["rating"]) ?>
                            <?= str_repeat("☆", 5 - (int) $review["rating"]) ?>
                        </div>

                    </div>

                    <p class="review-date">
                        <?= date("F j, Y", strtotime($review["created_at"])) ?>
                    </p>

                    <p class="review-text">
                        <?= nl2br(htmlspecialchars($review["comment"])) ?>
                    </p>

                    <?php if ($is_owner): ?>
                        <span class="own-review-label">Your Review</span>
                    <?php endif; ?>

                    <?php if ($is_owner || $is_admin): ?>

                        <div class="review-actions">

                            <?php if ($is_owner): ?>
                                <a
                                    href="edit-review.php?id=<?= (int) $review["id"] ?>"
                                    class="edit-btn"
                                >
                                    Edit Review
                                </a>
                            <?php endif; ?>

                            <a
                                href="delete-review.php?id=<?= (int) $review["id"] ?>"
                                class="delete-btn"
                                onclick="return confirm('Are you sure you want to delete this review?');"
                            >
                                Delete Review
                            </a>

                        </div>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="no-reviews">
                <p>
                    No reviews yet. Be the first to share your thoughts about this book.
                </p>
            </div>

        <?php endif; ?>

    </section>

    <!-- ADD REVIEW -->

    <section class="add-review-section">

        <h2>Write Your Review</h2>

        <?php if (!empty($review_message)): ?>
            <p class="review-notice">
                <?= htmlspecialchars($review_message) ?>
            </p>
        <?php endif; ?>

        <?php if (isset($_SESSION["user_id"])): ?>

            <form
                action="books-detail.php?id=<?= $book_id ?>"books-detail.php?id=" . $review["book_id"]);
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
