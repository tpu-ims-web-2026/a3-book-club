
<?php

require_once __DIR__ . "/database/db.php";

$book_id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$book = null;
$message = "";

if ($book_id <= 0) {
    $message = "Invalid book ID.";
} else {

    $sql = "SELECT * FROM books WHERE id = ?";

    $stmt = $conn->prepare($sql);

    if ($stmt) {

        $stmt->bind_param("i", $book_id);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $book = $result->fetch_assoc();
        } else {
            $message = "Book not found.";
        }

        $stmt->close();

    } else {
        $message = "Unable to retrieve book details.";
    }
}

?>