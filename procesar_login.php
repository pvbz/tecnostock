<?php
// Mostrar errores para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ... el resto de tu código
// procesar_login.php
session_start();
require_once 'conexion.php'; // Incluimos la conexión segura

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['correo']);
    $clave = trim($_POST['clave']);

    try {
        // Consulta preparada para evitar inyecciones SQL (Puntos extra en calidad de software)
        $sql = "SELECT * FROM Usuario WHERE correo = :correo AND estado = TRUE";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verificamos la contraseña
            if (password_verify($clave, $usuario['clave']) || $clave == $usuario['clave']) {
                // Login exitoso: guardamos datos en la sesión
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['nombre'] = $usuario['nombre'];
                
                // Redirigimos al panel principal 
                header("Location: dashboard.php");
                exit();
            } else {
                echo "<script>alert('Contraseña incorrecta.'); window.location.href='index.php';</script>";
            }
        } else {
            echo "<script>alert('Usuario no encontrado o inactivo.'); window.location.href='index.php';</script>";
        }
    } catch (PDOException $e) {
        die("Error de consulta: " . $e->getMessage());
    }
}
?>