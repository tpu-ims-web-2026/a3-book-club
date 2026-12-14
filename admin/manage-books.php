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

$message = "";

// CSRF koruması
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Kitap silme
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        die("Invalid request.");
    }

    $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
    $stmt->execute([(int)$_POST["delete_id"]]);

    header("Location: manage-books.php");
    exit;
}

// Kitap ekleme ve düzenleme
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save_book"])) {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        die("Invalid request.");
    }

    $id = (int)($_POST["id"] ?? 0);
    $title = trim($_POST["title"] ?? "");
    $author = trim($_POST["author"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $category = trim($_POST["category"] ?? "");

    if ($title === "" || $author === "") {
        $message = "Title and author are required.";
    } else {

        $coverImage = $_POST["old_cover_image"] ?? "";

        // Kapak görseli yükleme
        if (isset($_FILES["cover_image"]) &&
            $_FILES["cover_image"]["error"] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES["cover_image"]["error"] !== UPLOAD_ERR_OK) {
                $message = "File upload failed.";
            } elseif ($_FILES["cover_image"]["size"] > 1024 * 1024) {
                $message = "Image must be smaller than 1 MB.";
            } else {

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($_FILES["cover_image"]["tmp_name"]);

                $allowedTypes = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                if (!isset($allowedTypes[$mime])) {
                    $message = "Only JPG, PNG and WEBP images are allowed.";
                } else {

                    $uploadDir = __DIR__ . "/../uploads/book-covers/";

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $fileName = bin2hex(random_bytes(16)) . "." . $allowedTypes[$mime];

                    if (move_uploaded_file(
                        $_FILES["cover_image"]["tmp_name"],
                        $uploadDir . $fileName
                    )) {
                        $coverImage = "uploads/book-covers/" . $fileName;
                    } else {
                        $message = "Could not save image.";
                    }
                }
            }
        }

        if ($message === "") {

            if ($id > 0) {

                $stmt = $pdo->prepare("
                    UPDATE books
                    SET title = ?, author = ?, description = ?,
                        category = ?, cover_image = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $title,
                    $author,
                    $description,
                    $category,
                    $coverImage,
                    $id
                ]);

            } else {

                $stmt = $pdo->prepare("
                    INSERT INTO books
                    (title, author, description, category, cover_image)
                    VALUES (?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $title,
                    $author,
                    $description,
                    $category,
                    $coverImage
                ]);
            }

            header("Location: manage-books.php");
            exit;
        }
    }
}

// Düzenlenecek kitabı getir
$editBook = null;

if (isset($_GET["edit"])) {
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([(int)$_GET["edit"]]);
    $editBook = $stmt->fetch();
}

// Bütün kitapları getir
$books = $pdo->query("SELECT * FROM books ORDER BY id DESC")->fetchAll();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books | BookNest</title>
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

    <h2>Manage Books</h2>

    <p class="admin-description">
        Add, edit and delete books in the BookNest collection.
    </p>

    <?php if ($message !== ""): ?>
        <p class="admin-message"><?php echo e($message); ?></p>
    <?php endif; ?>

    <section class="admin-management">

        <h3><?php echo $editBook ? "Edit Book" : "Add New Book"; ?></h3>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="csrf_token"
                   value="<?php echo e($_SESSION["csrf_token"]); ?>">

            <input type="hidden" name="save_book" value="1">

            <input type="hidden" name="id"
                   value="<?php echo e($editBook["id"] ?? ""); ?>">

            <input type="hidden" name="old_cover_image"
                   value="<?php echo e($editBook["cover_image"] ?? ""); ?>">

            <label>Book Title</label>
            <input type="text" name="title" required
                   value="<?php echo e($editBook["title"] ?? ""); ?>">

            <label>Author</label>
            <input type="text" name="author" required
                   value="<?php echo e($editBook["author"] ?? ""); ?>">

            <label>Description</label>
            <textarea name="description"><?php
                echo e($editBook["description"] ?? "");
            ?></textarea>

            <label>Category</label>
            <input type="text" name="category"
                   value="<?php echo e($editBook["category"] ?? ""); ?>">

            <label>Book Cover (JPG, PNG or WEBP - Max 1 MB)</label>
            <input type="file" name="cover_image"
                   accept=".jpg,.jpeg,.png,.webp">

            <button type="submit" class="admin-button">
                <?php echo $editBook ? "Update Book" : "Add Book"; ?>
            </button>

            <?php if ($editBook): ?>
                <a href="manage-books.php" class="admin-button">
                    Cancel
                </a>
            <?php endif; ?>

        </form>

    </section>

    <section class="admin-management" style="margin-top: 35px;">

        <h3>All Books (<?php echo count($books); ?>)</h3>

        <div class="admin-table-wrapper">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($books as $book): ?>

                        <tr>
                            <td><?php echo e($book["id"]); ?></td>
                            <td><?php echo e($book["title"]); ?></td>
                            <td><?php echo e($book["author"]); ?></td>
                            <td><?php echo e($book["category"]); ?></td>

                            <td>
                                <a class="admin-edit"
                                   href="manage-books.php?edit=<?php echo e($book["id"]); ?>">
                                    Edit
                                </a>

                                <form method="POST" style="display:inline;"
                                      onsubmit="return confirm('Are you sure you want to delete this book?');">

                                    <input type="hidden" name="csrf_token"
                                           value="<?php echo e($_SESSION["csrf_token"]); ?>">

                                    <input type="hidden" name="delete_id"
                                           value="<?php echo e($book["id"]); ?>">

                                    <button type="submit" class="admin-delete">
                                        Delete
                                    </button>

                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    <?php if (count($books) === 0): ?>
                        <tr>
                            <td colspan="5">No books found.</td>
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