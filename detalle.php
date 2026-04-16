<?php 
include 'conexion.php'; 

// 1. Atrapamos el ID que viene en la URL usando $_GET
$id_proyecto = $_GET['id'];

// 2. Buscamos el proyecto específico
$consulta = $conexion->query("SELECT * FROM proyectos WHERE id = $id_proyecto");
$proyecto = $consulta->fetch_assoc();

if (!$proyecto) {
    die("Proyecto no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle: <?php echo $proyecto['titulo']; ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 40px; }
        .card-detalle { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
        .tag { background: #eef2ff; color: #4F5D95; padding: 5px 10px; border-radius: 15px; font-weight: bold; }
        .fecha { color: #888; font-size: 0.8em; }
        .volver { display: inline-block; margin-top: 20px; text-decoration: none; color: #007bff; }
    </style>
</head>
<body>

<div class="card-detalle">
    <h1><?php echo $proyecto['titulo']; ?></h1>
    <p>Tecnología: <span class="tag"><?php echo $proyecto['tecnologia']; ?></span></p>
    <hr>
    <h3>Descripción:</h3>
    <p><?php echo nl2br($proyecto['descripcion']); ?></p>
    
    <p class="fecha">Registrado el: <?php echo $proyecto['fecha_creacion']; ?></p>
    
    <a href="index.php" class="volver">← Volver a la lista</a>
</div>

</body>
</html>