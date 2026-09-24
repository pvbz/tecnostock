<?php
// movimientos.php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

try {
    // Obtenemos los productos para llenar el select del formulario
    $stmtProd = $conexion->query("SELECT id_producto, codigo, nombre, stock_actual FROM Producto WHERE estado = TRUE");
    $productos = $stmtProd->fetchAll(PDO::FETCH_ASSOC);

    // Obtenemos el historial de movimientos uniendo tablas (Información procesada)
    $sqlMov = "SELECT m.fecha_hora, m.tipo, m.cantidad, m.observacion, p.nombre as producto, u.nombre as usuario 
               FROM Movimiento m 
               INNER JOIN Producto p ON m.id_producto = p.id_producto 
               INNER JOIN Usuario u ON m.id_usuario = u.id_usuario 
               ORDER BY m.fecha_hora DESC LIMIT 20";
    $stmtMov = $conexion->query($sqlMov);
    $movimientos = $stmtMov->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar datos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Movimientos - TecnoStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Barra de Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">TecnoStock</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="movimientos.php">Movimientos</a>
                    </li>
                </ul>
                <span class="navbar-text me-3 text-white">
                    Usuario: <?php echo htmlspecialchars($_SESSION['nombre']); ?>
                </span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <!-- Formulario de Nuevo Movimiento -->
            <div class="col-md-4 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Registrar Movimiento</h5>
                    </div>
                    <div class="card-body">
                        <form action="procesar_movimiento.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Tipo de Movimiento</label>
                                <select class="form-select" name="tipo" required>
                                    <option value="entrada">Entrada (Aumenta stock)</option>
                                    <option value="salida">Salida (Disminuye stock)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Producto</label>
                                <select class="form-select" name="id_producto" required>
                                    <option value="">Seleccione un producto...</option>
                                    <?php foreach ($productos as $prod): ?>
                                        <option value="<?php echo $prod['id_producto']; ?>">
                                            <?php echo htmlspecialchars($prod['codigo'] . ' - ' . $prod['nombre']); ?> 
                                            (Stock: <?php echo $prod['stock_actual']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Cantidad</label>
                                <input type="number" class="form-control" name="cantidad" min="1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Observación (Opcional)</label>
                                <textarea class="form-control" name="observacion" rows="2"></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-bold">Guardar Movimiento</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabla de Historial -->
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Historial Reciente</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Tipo</th>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th>Usuario</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($movimientos) > 0): ?>
                                        <?php foreach ($movimientos as $mov): ?>
                                            <tr>
                                                <td><?php echo date('d/m/Y H:i', strtotime($mov['fecha_hora'])); ?></td>
                                                <td>
                                                    <?php if ($mov['tipo'] == 'entrada'): ?>
                                                        <span class="badge bg-success">Entrada</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Salida</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($mov['producto']); ?></td>
                                                <td><?php echo htmlspecialchars($mov['cantidad']); ?></td>
                                                <td><?php echo htmlspecialchars($mov['usuario']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="py-3">No hay movimientos registrados.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>