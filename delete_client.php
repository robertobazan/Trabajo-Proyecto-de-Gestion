<?php
include("connection.php");
session_start();

// Proteger la página: solo para administradores
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}

if (isset($_GET['id'])) {
    $id_cliente = mysqli_real_escape_string($conn, $_GET['id']);

    // Usar sentencias preparadas para mayor seguridad
    $stmt = $conn->prepare("DELETE FROM clientes WHERE id_cliente = ?");
    $stmt->bind_param("i", $id_cliente);

    if ($stmt->execute()) {
        // Éxito al eliminar
        header('location:admin.php');
    } else {
        // Error al eliminar
        echo "Error al eliminar el cliente: " . $stmt->error;
    }
    $stmt->close();
} else {
    // Si no se proporciona un ID, redirigir
    header('location:admin.php');
}
?>