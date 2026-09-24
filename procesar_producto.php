<?php
// procesar_producto.php
session_start();
require_once 'conexion.php';

// Validar que la petición venga del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recolectar y limpiar los datos (Hardware/Entrada)
    $codigo = trim($_POST['codigo']);
    $nombre = trim($_POST['nombre']);
    $id_categoria = (int)$_POST['id_categoria'];
    $descripcion = trim($_POST['descripcion']);
    $precio = (float)$_POST['precio'];
    $stock_actual = (int)$_POST['stock_actual'];
    $stock_minimo = (int)$_POST['stock_minimo'];

    // Validación del servidor: Regla de negocio (Procedimientos)
    if ($precio < 0 || $stock_actual < 0 || $stock_minimo < 0) {
        echo "<script>alert('Error: El precio y los stocks no pueden ser negativos.'); window.location.href='crear_producto.php';</script>";
        exit();
    }

    try {
        // Consulta preparada con PDO para guardar los datos de forma segura
        $sql = "INSERT INTO Producto (codigo, nombre, descripcion, precio, stock_actual, stock_minimo, id_categoria, estado) 
                VALUES (:codigo, :nombre, :descripcion, :precio, :stock_actual, :stock_minimo, :id_categoria, TRUE)";
        
        $stmt = $conexion->prepare($sql);
        
        // Vincular parámetros
        $stmt->bindParam(':codigo', $codigo);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':stock_actual', $stock_actual);
        $stmt->bindParam(':stock_minimo', $stock_minimo);
        $stmt->bindParam(':id_categoria', $id_categoria);
        
        // Ejecutar inserción
        $stmt->execute();
        
        // Si todo sale bien, volvemos al dashboard
        header("Location: dashboard.php");
        exit();

    } catch (PDOException $e) {
        // 23000 es el código de error SQL para "violación de restricción de unicidad" (Código duplicado)
        if ($e->getCode() == 23000) {
            echo "<script>alert('Error: El código de producto ya está registrado en el sistema. Debe ser único.'); window.location.href='crear_producto.php';</script>";
        } else {
            die("Error crítico al registrar producto: " . $e->getMessage());
        }
    }
} else {
    // Si alguien intenta entrar directo por la URL sin enviar el formulario
    header("Location: dashboard.php");
    exit();
}
?>