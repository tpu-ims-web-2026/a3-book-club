

<?php
require_once __DIR__ . "/database/db.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $author = trim($_POST["author"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $cover_image = trim($_POST["cover_image"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if (empty($title) || empty($author) || empty($category)) {
        $message = "Please fill in all required fields.";
    } else {
        try {
            $sql = "INSERT INTO books (title, author, category, cover_image, description)
                    VALUES (:title, :author, :category, :cover_image, :description)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":title" => $title,
                ":author" => $author,
                ":category" => $category,
                ":cover_image" => $cover_image,
                ":description" => $description
            ]);

            $success = true;
            $message = "Book added successfully!";

        } catch (PDOException $e) {
            $message = "Failed to add book: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book | BookNest</title>
    <link rel="stylesheet" href="css/register.css">

    <style>
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 13px 14px;
            background-color: #FCFBF8;
            border: 1px solid #E5DED2;
            border-radius: 5px;
            outline: none;
            color: #514438;
            font-family: Georgia, serif;
            font-size: 14px;
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #354B3C;
        }

        .add-book-btn {
            width: 100%;
            padding: 14px;
            background-color: #354B3C;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .add-book-btn:hover {
            background-color: #26392D;
        }
    </style>
</head>

<body>

<header class="header">
    <div class="logo">
        <a href="index.html">BookNest</a>
    </div>

    <nav class="navbar">
        <a href="index.html">Home</a>
        <a href="books.html">Books</a>
        <a href="club.html">Our Club</a>
    </nav>

    <div class="nav-buttons">
        <a href="login.html" class="login-btn">Login</a>
    </div>
</header>

<main>
    <section class="register-section">
        <div class="register-container">

            <div class="register-intro">
                <p class="section-label">GROW OUR COLLECTION</p>
                <h1>Add a New Book</h1>
                <p>
                    Share a book with the BookNest community.
                    Add its details and help other readers discover
                    their next favorite story.
                </p>
            </div>

            <div class="register-form-container">
                <h2>Book Information</h2>
                <p class="form-description">
                    Fill in the details below to add a book.
                </p>

                <?php if ($message !== ""): ?>
                    <div class="<?php echo $success ? 'success-message' : 'error-message'; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form action="add-books.php" method="POST">

                    <div class="form-group">
                        <label for="title">Book Title *</label>
                        <input type="text" id="title" name="title"
                               placeholder="Enter book title" required>
                    </div>

                    <div class="form-group">
                        <label for="author">Author *</label>
                        <input type="text" id="author" name="author"
                               placeholder="Enter author name" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Category *</label>
                        <input type="text" id="category" name="category"
                               placeholder="e.g. Novel, Fiction, History" required>
                    </div>

                    <div class="form-group">
                        <label for="cover_image">Cover Image URL</label>
                        <input type="url" id="cover_image" name="cover_image"
                               placeholder="https://example.com/book-cover.jpg">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description"
                                  placeholder="Write a short description of the book..."></textarea>
                    </div>

                    <button type="submit" class="add-book-btn">
                        Add Book
                    </button>

                </form>
            </div>

        </div>
    </section>
</main>

<footer class="footer">
    <div class="footer-content">
        <div class="footer-about">
            <h2>BookNest</h2>
            <p>Discover books, share reviews and connect with readers.</p>
        </div>

        <div class="footer-links">
            <h3>Quick Links</h3>
            <a href="index.html">Home</a>
            <a href="books.html">Books</a>
            <a href="club.html">Our Club</a>
        </div>

        <div class="footer-account">
            <h3>Account</h3>
            <a href="login.html">Login</a>
            <a href="register.html">Register</a>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 BookNest. All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>
