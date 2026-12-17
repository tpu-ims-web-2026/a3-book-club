<?php

session_start();

require_once __DIR__ . "/../database/db.php";


// REGISTER
if (isset($_POST['register'])) {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $terms = $_POST['terms'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        header("Location: ../register.php?error=empty");
        exit;
    }

    if ($password !== $confirm_password) {
        header("Location: ../register.php?error=password");
        exit;
    }

    if (strlen($password) < 8) {
        header("Location: ../register.php?error=short");
        exit;
    }

    if ($terms !== 'accepted') {
        header("Location: ../register.php?error=terms");
        exit;
    }

    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->fetch()) {
        header("Location: ../register.php?error=exists");
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
    );

    $stmt->execute([$name, $email, $hashed_password]);

    header("Location: ../login.php?success=registered");
    exit;
}


// LOGIN
if (isset($_POST['login'])) {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        header("Location: ../index.php");
        exit;

    } else {
        header("Location: ../login.php?error=invalid");
        exit;
    }
}


// LOGOUT
if (isset($_GET['logout'])) {

    session_unset();
    session_destroy();

    header("Location: ../login.php");
    exit;
}

?>
