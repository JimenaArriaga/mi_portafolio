<?php
include 'conexion.php';

// 1. Verificamos que el ID llegue por la URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 2. Preparamos la orden de eliminación
    // Es vital usar el WHERE para no borrar toda la tabla por error
    $sql = "DELETE FROM proyectos WHERE id = $id";

    // 3. Ejecutamos y redirigimos
    if ($conexion->query($sql) === TRUE) {
        header("Location: index.php?mensaje=eliminado");
    } else {
        echo "Error al eliminar: " . $conexion->error;
    }
}

$conexion->close();
?>