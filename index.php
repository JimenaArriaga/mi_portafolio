<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Proyectos | Panel Principal</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 40px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .btn-detalle { background: #4F5D95; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.9em; margin-right: 5px; }
        /* Estilo para el botón eliminar */
        .btn-eliminar { background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.9em; }
        .btn-nuevo { background: #28a745; color: white; padding: 10px; text-decoration: none; border-radius: 5px; float: right; }
        .btn-nuevo:hover { background: #218838; }
    </style>
</head>
<body>

<div class="container">
    <a href="nuevo.php" class="btn-nuevo">+ Agregar Nuevo Proyecto</a>
    <h2>📁 Mis Proyectos</h2>
    
    <table>
        <thead>
            <tr>
                <th>Proyecto</th>
                <th style="width: 200px;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $resultado = $conexion->query("SELECT id, titulo FROM proyectos ORDER BY id DESC");
            
            if ($resultado->num_rows > 0) {
                while($fila = $resultado->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $fila['titulo'] . "</td>";
                    // Dentro del while de index.php
                    echo "<td>";
                    echo "<a href='detalle.php?id=" . $fila['id'] . "' class='btn-detalle'>Ver</a> ";
                    echo "<a href='editar.php?id=" . $fila['id'] . "' style='background:#ffc107; color:black; padding:5px 10px; text-decoration:none; border-radius:4px; font-size:0.9em;'>Editar</a> ";
                    echo "<a href='eliminar.php?id=" . $fila['id'] . "' class='btn-eliminar' onclick='return confirm(\"¿Deseas eliminar?\")'>Eliminar</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='2' style='text-align:center;'>No hay proyectos registrados aún.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>