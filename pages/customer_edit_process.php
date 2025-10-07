<?php
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];

    // Basic validation
    if (empty($id) || empty($nombre) || empty($apellido) || empty($email)) {
        // Redirect back with an error message
        header("Location: customer_edit.php?id=$id&error=emptyfields");
        exit();
    }

    // Check if email already exists for another customer
    $stmt = $pdo->prepare("SELECT id FROM clientes WHERE email = ? AND id != ?");
    $stmt->execute([$email, $id]);
    if ($stmt->fetch()) {
        // Redirect back with an error message
        header("Location: customer_edit.php?id=$id&error=emailtaken");
        exit();
    }

    $stmt = $pdo->prepare("UPDATE clientes SET nombre = ?, apellido = ?, email = ?, telefono = ?, direccion = ? WHERE id = ?");

    if ($stmt->execute([$nombre, $apellido, $email, $telefono, $direccion, $id])) {
        header("Location: customers.php?success=updated");
        exit();
    } else {
        header("Location: customer_edit.php?id=$id&error=dberror");
        exit();
    }
}
?>