<?php
$servidor = "localhost:3307";
$usuario = "root";
$password = ""; // En XAMPP por defecto viene vacío
$db = "gestion_proyectos";

// Crear la conexión
$conexion = new mysqli($servidor, $usuario, $password, $db);

// Verificar si hay error
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
 echo "Conexión exitosa"; // Descomenta esto para probar si funciona
?>