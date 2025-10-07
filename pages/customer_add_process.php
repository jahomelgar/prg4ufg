<?php
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];

    // Basic validation
    if (empty($nombre) || empty($apellido) || empty($email)) {
        // Redirect back with an error message
        header("Location: customer_add.php?error=emptyfields");
        exit();
    }

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM clientes WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        // Redirect back with an error message
        header("Location: customer_add.php?error=emailtaken");
        exit();
    }

    $stmt = $pdo->prepare("INSERT INTO clientes (nombre, apellido, email, telefono, direccion) VALUES (?, ?, ?, ?, ?)");

    if ($stmt->execute([$nombre, $apellido, $email, $telefono, $direccion])) {
        header("Location: customers.php?success=added");
        exit();
    } else {
        header("Location: customer_add.php?error=dberror");
        exit();
    }
}
?>