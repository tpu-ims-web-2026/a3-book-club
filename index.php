
<?php

session_start();

require_once __DIR__ . "/database/db.php";

// Kullanıcı oturum kontrolü
$isLoggedIn = isset($_SESSION["user_id"]);
$userName = $_SESSION["name"] ?? "";

// Featured Books: Son eklenen 4 kitabı getir
$booksQuery = "
    SELECT 
        books.*,
        COALESCE(AVG(reviews.rating), 0) AS average_rating,
        COUNT(reviews.id) AS review_count
    FROM books
    LEFT JOIN reviews ON books.id = reviews.book_id
    GROUP BY books.id
    ORDER BY books.created_at DESC
    LIMIT 4
";

$booksResult = $conn->query($booksQuery);


// Recent Reviews: Son 3 yorumu getir
$reviewsQuery = "
    SELECT
        reviews.id,
        reviews.rating,
        reviews.comment,
        reviews.created_at,
        books.title AS book_title,
        users.name AS user_name
    FROM reviews
    INNER JOIN books ON reviews.book_id = books.id
    INNER JOIN users ON reviews.user_id = users.id
    ORDER BY reviews.created_at DESC
    LIMIT 3
";

$reviewsResult = $conn->query($reviewsQuery);

?>
