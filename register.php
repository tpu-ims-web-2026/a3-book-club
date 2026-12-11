
<?php
require_once __DIR__ . "/database/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (empty($name) || empty($email) || empty($password)) {
        $message = "Please fill in all fields.";

    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match!";

    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";

    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
        );

        if (!$stmt) {
            die("SQL Error: " . $conn->error);
        }

        $stmt->bind_param("sss", $name, $email, $hashed_password);

        if ($stmt->execute()) {
            header("Location: login.html?registered=success");
            exit;
        } else {
            $message = "Registration failed: " . $stmt->error;
        }

        $stmt->close();
    }

    echo $message;
}
?>


