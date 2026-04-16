<?php 
include 'conexion.php'; 
$id = $_GET['id'];
$consulta = $conexion->query("SELECT * FROM proyectos WHERE id = $id");
$p = $consulta->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Proyecto</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; display: flex; justify-content: center; padding: 50px; }
        .card { background: white; padding: 30px; border-radius: 12px; width: 100%; max-width: 450px; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #ffc107; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
<div class="card">
    <h2>✏️ Editar Proyecto</h2>
    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">

        <label>Título:</label>
        <input type="text" name="titulo" value="<?php echo $p['titulo']; ?>" required>

        <label>Tecnología:</label>
        <input type="text" name="tecnologia" value="<?php echo $p['tecnologia']; ?>" required>

        <label>Descripción:</label>
        <textarea name="descripcion" rows="4"><?php echo $p['descripcion']; ?></textarea>

        <button type="submit">Guardar Cambios</button>
    </form>
    <br>
    <a href="index.php">Cancelar</a>
</div>
</body>
</html>