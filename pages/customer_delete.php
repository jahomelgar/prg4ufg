<?php
require '../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: customers.php");
    exit();
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");

if ($stmt->execute([$id])) {
    header("Location: customers.php?success=deleted");
    exit();
} else {
    header("Location: customers.php?error=dberror");
    exit();
}
?>