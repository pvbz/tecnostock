<?php
// procesar_movimiento.php
session_start();
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo = $_POST['tipo'];
    $id_producto = (int)$_POST['id_producto'];
    $cantidad = (int)$_POST['cantidad'];
    $observacion = trim($_POST['observacion']);
    $id_usuario = $_SESSION['id_usuario'];

    if ($cantidad <= 0) {
        echo "<script>alert('La cantidad debe ser mayor a cero.'); window.location.href='movimientos.php';</script>";
        exit();
    }

    try {
        // Iniciamos la transacción
        $conexion->beginTransaction();

        // 1. Verificamos el stock actual del producto
        $stmtStock = $conexion->prepare("SELECT stock_actual FROM Producto WHERE id_producto = :id");
        $stmtStock->bindParam(':id', $id_producto);
        $stmtStock->execute();
        $producto = $stmtStock->fetch(PDO::FETCH_ASSOC);

        if (!$producto) {
            throw new Exception("Producto no encontrado.");
        }

        $nuevo_stock = $producto['stock_actual'];

        // 2. Aplicamos la regla de negocio
        if ($tipo == 'entrada') {
            $nuevo_stock += $cantidad;
        } else if ($tipo == 'salida') {
            if ($nuevo_stock - $cantidad < 0) {
                // Cancelamos todo si la salida deja el stock negativo
                $conexion->rollBack();
                echo "<script>alert('Error: La salida superaría el stock disponible. Operación cancelada.'); window.location.href='movimientos.php';</script>";
                exit();
            }
            $nuevo_stock -= $cantidad;
        }

        // 3. Actualizamos el stock en la tabla Producto
        $stmtUpdate = $conexion->prepare("UPDATE Producto SET stock_actual = :stock WHERE id_producto = :id");
        $stmtUpdate->bindParam(':stock', $nuevo_stock);
        $stmtUpdate->bindParam(':id', $id_producto);
        $stmtUpdate->execute();

        // 4. Registramos el movimiento
        $stmtInsert = $conexion->prepare("INSERT INTO Movimiento (tipo, cantidad, observacion, id_producto, id_usuario) 
                                          VALUES (:tipo, :cantidad, :observacion, :id_producto, :id_usuario)");
        $stmtInsert->bindParam(':tipo', $tipo);
        $stmtInsert->bindParam(':cantidad', $cantidad);
        $stmtInsert->bindParam(':observacion', $observacion);
        $stmtInsert->bindParam(':id_producto', $id_producto);
        $stmtInsert->bindParam(':id_usuario', $id_usuario);
        $stmtInsert->execute();

        // Confirmamos la transacción (ambas operaciones se guardan juntas)
        $conexion->commit();
        
        echo "<script>alert('Movimiento registrado exitosamente.'); window.location.href='movimientos.php';</script>";

    } catch (Exception $e) {
        // Si hay cualquier error, revertimos todo
        $conexion->rollBack();
        die("Error al procesar el movimiento: " . $e->getMessage());
    }
} else {
    header("Location: movimientos.php");
}
?>