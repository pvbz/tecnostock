<?php
// desactivar_producto.php
session_start();
require_once 'conexion.php';

// Validamos que el usuario esté logueado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

// Verificamos que se haya enviado el ID del producto a desactivar
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_producto = (int)$_GET['id'];
    
    try {
        // En lugar de hacer un DELETE, hacemos un UPDATE del estado (Desactivación Lógica)
        $sql = "UPDATE Producto SET estado = FALSE WHERE id_producto = :id_producto";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':id_producto', $id_producto);
        
        if ($stmt->execute()) {
            echo "<script>alert('El producto fue desactivado exitosamente.'); window.location.href='dashboard.php';</script>";
        } else {
            echo "<script>alert('No se pudo desactivar el producto.'); window.location.href='dashboard.php';</script>";
        }
    } catch (PDOException $e) {
        die("Error al desactivar el producto: " . $e->getMessage());
    }
} else {
    // Si no hay ID válido, redirigimos al dashboard
    header("Location: dashboard.php");
}
exit();
?>