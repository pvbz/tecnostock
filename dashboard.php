<?php
// dashboard.php
session_start();
require_once 'conexion.php';

// Validamos que el usuario esté logueado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

// Lógica del buscador
$termino_busqueda = "";
// Consulta base: trae los productos activos y el nombre de su categoría uniendo las dos tablas
$sql = "SELECT p.*, c.nombre as categoria_nombre 
        FROM Producto p 
        INNER JOIN Categoria c ON p.id_categoria = c.id_categoria 
        WHERE p.estado = TRUE";

// Si el usuario usó el buscador, agregamos filtros a la consulta
if (isset($_GET['buscar']) && !empty(trim($_GET['buscar']))) {
    $termino_busqueda = trim($_GET['buscar']);
    // Buscamos coincidencias en nombre, código o categoría
    $sql .= " AND (p.nombre LIKE :busqueda OR p.codigo LIKE :busqueda OR c.nombre LIKE :busqueda)";
}

try {
    $stmt = $conexion->prepare($sql);
    if ($termino_busqueda !== "") {
        // Añadimos comodines % para buscar en cualquier parte del texto
        $param = "%" . $termino_busqueda . "%";
        $stmt->bindParam(':busqueda', $param);
    }
    $stmt->execute();
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar productos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoStock - Panel Principal</title>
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
                        <a class="nav-link active" href="dashboard.php">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="movimientos.php">Movimientos</a>
                    </li>
                </ul>
                <span class="navbar-text me-3 text-white">
                    Usuario: <?php echo htmlspecialchars($_SESSION['nombre']); ?>
                </span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <!-- Contenedor Principal -->
    <div class="container mt-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Catálogo de Productos</h2>
            <a href="crear_producto.php" class="btn btn-primary">Registrar Nuevo Producto</a>
        </div>

        <!-- Buscador -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="dashboard.php" method="GET" class="d-flex">
                    <input type="text" name="buscar" class="form-control me-2" placeholder="Buscar por código, nombre o categoría..." value="<?php echo htmlspecialchars($termino_busqueda); ?>">
                    <button type="submit" class="btn btn-outline-secondary">Buscar</button>
                    <?php if($termino_busqueda !== ""): ?>
                        <a href="dashboard.php" class="btn btn-outline-danger ms-2">Limpiar</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <!-- Tabla de Productos -->
        <div class="card shadow">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Stock Actual</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($productos) > 0): ?>
                                <?php foreach ($productos as $prod): ?>
                                    
                                    <!-- Validación de Alerta de Stock Bajo (Regla de negocio) -->
                                    <?php 
                                    $clase_alerta = "";
                                    $icono_alerta = "";
                                    if ($prod['stock_actual'] < $prod['stock_minimo']) {
                                        $clase_alerta = "table-danger"; // Pinta la fila de rojo suave
                                        $icono_alerta = ' <span class="badge bg-danger">¡Stock Bajo!</span>';
                                    }
                                    ?>

                                    <tr class="<?php echo $clase_alerta; ?>">
                                        <td><?php echo htmlspecialchars($prod['codigo']); ?></td>
                                        <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                                        <td><?php echo htmlspecialchars($prod['categoria_nombre']); ?></td>
                                        <td>$<?php echo number_format($prod['precio'], 0, ',', '.'); ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($prod['stock_actual']); ?></strong> 
                                            <?php echo $icono_alerta; ?>
                                        </td>
                                        <td>
                                            <a href="editar_producto.php?id=<?php echo $prod['id_producto']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                            <a href="desactivar_producto.php?id=<?php echo $prod['id_producto']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que desea desactivar este producto?');">Desactivar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">No se encontraron productos.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</body>
</html>