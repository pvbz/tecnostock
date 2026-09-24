<?php
// actualizar_producto.php
session_start();
require_once 'conexion.php';

// Validar que la petición venga del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recibir y limpiar los datos
    $id_producto = (int)$_POST['id_producto'];
    $nombre = trim($_POST['nombre']);
    $id_categoria = (int)$_POST['id_categoria'];
    $descripcion = trim($_POST['descripcion']);
    $precio = (float)$_POST['precio'];
    $stock_actual = (int)$_POST['stock_actual'];
    $stock_minimo = (int)$_POST['stock_minimo'];

    // Validación del servidor: Regla de negocio (Precios y stocks no negativos)
    if ($precio < 0 || $stock_actual < 0 || $stock_minimo < 0) {
        echo "<script>alert('Error: El precio y los stocks no pueden ser negativos.'); window.location.href='editar_producto.php?id=$id_producto';</script>";
        exit();
    }

    try {
        // Hacemos el UPDATE. Fíjate que NO actualizamos el "codigo" para respetar la regla de negocio.
        $sql = "UPDATE Producto 
                SET nombre = :nombre, 
                    id_categoria = :id_categoria, 
                    descripcion = :descripcion, 
                    precio = :precio, 
                    stock_actual = :stock_actual, 
                    stock_minimo = :stock_minimo 
                WHERE id_producto = :id_producto";
                
        $stmt = $conexion->prepare($sql);
        
        // Vinculamos los parámetros para evitar inyecciones SQL
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':id_categoria', $id_categoria);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':stock_actual', $stock_actual);
        $stmt->bindParam(':stock_minimo', $stock_minimo);
        $stmt->bindParam(':id_producto', $id_producto);
        
        $stmt->execute();
        
        echo "<script>alert('Producto actualizado correctamente.'); window.location.href='dashboard.php';</script>";
        exit();

    } catch (PDOException $e) {
        die("Error crítico al actualizar producto: " . $e->getMessage());
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>