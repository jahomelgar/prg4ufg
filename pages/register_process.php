<?php
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Basic validation
    if (empty($username) || empty($password)) {
        // Handle error, maybe redirect back to registration with an error message
        header("Location: register.php?error=emptyfields");
        exit();
    }

    // Check if username already exists
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        // Handle error, username taken
        header("Location: register.php?error=usernametaken");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO usuarios (username, password) VALUES (?, ?)");

    if ($stmt->execute([$username, $hashed_password])) {
        header("Location: ../index.php?success=registered");
        exit();
    } else {
        header("Location: register.php?error=dberror");
        exit();
    }
}
?>