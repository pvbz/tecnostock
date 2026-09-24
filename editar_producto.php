<?php
// editar_producto.php
session_start();
require_once 'conexion.php';

// Validamos sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

// Validamos que venga un ID por la URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id_producto = (int)$_GET['id'];

try {
    // 1. Buscamos los datos actuales del producto
    $sql = "SELECT * FROM Producto WHERE id_producto = :id_producto AND estado = TRUE";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id_producto', $id_producto);
    $stmt->execute();
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);

    // Si no existe o está desactivado, lo devolvemos al panel
    if (!$producto) {
        header("Location: dashboard.php");
        exit();
    }

    // 2. Cargamos las categorías para el menú desplegable
    $stmtCat = $conexion->query("SELECT id_categoria, nombre FROM Categoria WHERE estado = TRUE");
    $categorias = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error de base de datos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto - TecnoStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Editar Producto</h4>
                        <a href="dashboard.php" class="btn btn-light btn-sm">Volver</a>
                    </div>
                    <div class="card-body">
                        <!-- Enviaremos los datos a actualizar_producto.php -->
                        <form action="actualizar_producto.php" method="POST">
                            
                            <!-- Campo oculto con el ID del producto -->
                            <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Código del Producto (No editable)</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($producto['codigo']); ?>" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" class="form-control" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Categoría</label>
                                <select class="form-select" name="id_categoria" required>
                                    <?php foreach ($categorias as $cat): ?>
                                        <option value="<?php echo $cat['id_categoria']; ?>" <?php echo ($cat['id_categoria'] == $producto['id_categoria']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea class="form-control" name="descripcion" rows="2" required><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Precio ($)</label>
                                    <input type="number" class="form-control" name="precio" min="0" step="0.01" value="<?php echo htmlspecialchars($producto['precio']); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Stock Actual</label>
                                    <input type="number" class="form-control" name="stock_actual" min="0" value="<?php echo htmlspecialchars($producto['stock_actual']); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Stock Mínimo</label>
                                    <input type="number" class="form-control" name="stock_minimo" min="0" value="<?php echo htmlspecialchars($producto['stock_minimo']); ?>" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-warning w-100 fw-bold">Actualizar Datos</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>