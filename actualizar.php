<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $titulo = htmlspecialchars($_POST['titulo']);
    $tecnologia = htmlspecialchars($_POST['tecnologia']);
    $descripcion = htmlspecialchars($_POST['descripcion']);

    // Usamos UPDATE para modificar el registro existente
    $sql = "UPDATE proyectos SET 
            titulo = '$titulo', 
            tecnologia = '$tecnologia', 
            descripcion = '$descripcion' 
            WHERE id = $id";

    if ($conexion->query($sql) === TRUE) {
        header("Location: index.php?mensaje=actualizado");
    } else {
        echo "Error al actualizar: " . $conexion->error;
    }
}
$conexion->close();
?>