
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "a3_book_club";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>
