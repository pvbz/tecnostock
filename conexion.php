<?php
// conexion.php

$host = "localhost";
$dbname = "tecnostock_db"; // El nombre de la base de datos que creamos en el paso anterior
$username = "root"; // Usuario por defecto de XAMPP
$password = ""; // Contraseña por defecto de XAMPP (suele estar vacía)

try {
    // Creamos la conexión usando PDO, como lo pide el caso
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Configuramos PDO para que lance excepciones cuando ocurra un error
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Descomenta la siguiente línea temporalmente si quieres probar que la conexión funciona
    // echo "Conexión exitosa a la base de datos TecnoStock";

} catch (PDOException $e) {
    // Si hay un error, lo mostramos y detenemos la ejecución
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>