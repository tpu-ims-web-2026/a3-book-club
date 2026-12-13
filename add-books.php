<?php

require_once __DIR__ . "/database/db.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $author = trim($_POST["author"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $image = trim($_POST["image"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if (
        empty($title) ||
        empty($author) ||
        empty($category)
    ) {

        $message = "Please fill in all required fields.";

    } else {

        $sql = "INSERT INTO books (title, author, category, image, description)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if ($stmt) {

            $stmt->bind_param(
                "sssss",
                $title,
                $author,
                $category,
                $image,
                $description
            );

            if ($stmt->execute()) {

                $success = true;
                $message = "Book added successfully!";

            } else {

                $message = "Failed to add book.";

            }

            $stmt->close();

        } else {

            $message = "Database query failed.";

        }
    }
}

?>