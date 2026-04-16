<?php
// 1. Incluimos la conexión que ya creamos
include 'conexion.php';

// 2. Verificamos que los datos vengan por el método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Recogemos los datos del formulario usando los "names" que pusimos
    // htmlspecialchars ayuda a evitar que alguien inyecte código malicioso
    $titulo = htmlspecialchars($_POST['titulo']);
    $tecnologia = htmlspecialchars($_POST['tecnologia']);
    $descripcion = htmlspecialchars($_POST['descripcion']);

    // 4. Preparamos la orden SQL (Insertar)
    $sql = "INSERT INTO proyectos (titulo, tecnologia, descripcion) 
            VALUES ('$titulo', '$tecnologia', '$descripcion')";

    // 5. Ejecutamos la orden y verificamos
    if ($conexion->query($sql) === TRUE) {
        // Si sale bien, nos manda de regreso al inicio con un mensaje
        header("Location: principal.php");
    } else {
        // Si hay error, nos lo muestra
        echo "Error al guardar: " . $conexion->error;
    }
}

// 6. Cerramos la conexión para liberar memoria
$conexion->close();
?>