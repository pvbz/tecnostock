<?php
// crear_producto.php
session_start();
require_once 'conexion.php';

// Verificamos que el usuario esté logueado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

// Obtenemos las categorías activas de la base de datos para mostrarlas en el formulario
try {
    $stmt = $conexion->query("SELECT id_categoria, nombre FROM Categoria WHERE estado = TRUE");
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar categorías: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Producto - TecnoStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Registrar Nuevo Producto</h4>
                        <a href="dashboard.php" class="btn btn-light btn-sm">Volver</a>
                    </div>
                    <div class="card-body">
                        <!-- El formulario enviará los datos a procesar_producto.php -->
                        <form action="procesar_producto.php" method="POST">
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Código del Producto</label>
                                    <input type="text" class="form-control" name="codigo" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" class="form-control" name="nombre" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Categoría</label>
                                <select class="form-select" name="id_categoria" required>
                                    <option value="">Seleccione una categoría...</option>
                                    <?php foreach ($categorias as $cat): ?>
                                        <option value="<?php echo $cat['id_categoria']; ?>">
                                            <?php echo htmlspecialchars($cat['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea class="form-control" name="descripcion" rows="2" required></textarea>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Precio ($)</label>
                                    <!-- min="0" ayuda a validar que no sea negativo en el cliente -->
                                    <input type="number" class="form-control" name="precio" min="0" step="0.01" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Stock Actual</label>
                                    <input type="number" class="form-control" name="stock_actual" min="0" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Stock Mínimo</label>
                                    <input type="number" class="form-control" name="stock_minimo" min="0" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Guardar Producto</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>