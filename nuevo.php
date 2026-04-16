<?php 
// Importamos la conexión por si en un futuro quisieras validar algo desde la DB
include 'conexion.php'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Proyecto | Mi Portafolio</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; display: flex; flex-direction: column; align-items: center; padding: 50px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 450px; }
        h2 { color: #333; text-align: center; margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; color: #666; font-size: 0.9em; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        button { width: 100%; padding: 12px; background-color: #28a745; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 1em; font-weight: bold; }
        button:hover { background-color: #218838; }
        .btn-volver { display: block; text-align: center; margin-top: 15px; color: #007bff; text-decoration: none; font-size: 0.9em; }
        .btn-volver:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="card">
    <h2>🚀 Registrar Proyecto</h2>
    
    <form action="guardar.php" method="POST">
        
        <label>Nombre del Proyecto:</label>
        <input type="text" name="titulo" placeholder="Ej: Snowman Platformer" required>

        <label>Tecnología principal:</label>
        <input type="text" name="tecnologia" placeholder="Ej: Unity, C#, PHP" required>

        <label>Descripción:</label>
        <textarea name="descripcion" rows="4" placeholder="Cuéntanos de qué trata el proyecto..."></textarea>

        <button type="submit">Guardar Proyecto</button>
    </form>

    <a href="index.php" class="btn-volver">← Volver al listado principal</a>
</div>

</body>
</html>