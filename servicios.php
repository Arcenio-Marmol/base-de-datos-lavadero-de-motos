<?php
session_start();
include 'conexion.php';

// Obtener todos los servicios
$sql = "SELECT * FROM servicios ORDER BY nombre_servicio ASC";
$resultado = mysqli_query($conexion, $sql);
$servicios = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Servicios</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #333;
            font-size: 28px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }
        
        .btn-agregar {
            background: #667eea;
            color: white;
        }
        
        .btn-agregar:hover {
            background: #5568d3;
        }
        
        .btn-volver {
            background: #999;
            color: white;
            margin-left: 10px;
        }
        
        .btn-volver:hover {
            background: #777;
        }
        
        .btn-editar {
            background: #4CAF50;
            color: white;
            padding: 5px 10px;
            font-size: 12px;
        }
        
        .btn-editar:hover {
            background: #45a049;
        }
        
        .btn-eliminar {
            background: #f44336;
            color: white;
            padding: 5px 10px;
            font-size: 12px;
        }
        
        .btn-eliminar:hover {
            background: #da190b;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        table thead {
            background: #667eea;
            color: white;
        }
        
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        table tbody tr:hover {
            background: #f9f9f9;
        }
        
        .acciones {
            display: flex;
            gap: 5px;
        }
        
        .mensaje {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .mensaje-exito {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .vacio {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        .precio {
            color: #27ae60;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧽 Gestionar Servicios</h1>
            <div>
                <a href="agregar_servicio.php" class="btn btn-agregar">+ Agregar Servicio</a>
                <a href="index.php" class="btn btn-volver">← Volver</a>
            </div>
        </div>
        
        <?php
        if (isset($_GET['mensaje'])) {
            echo '<div class="mensaje mensaje-exito">' . htmlspecialchars($_GET['mensaje']) . '</div>';
        }
        ?>
        
        <?php if (count($servicios) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre del Servicio</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Duración (min)</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($servicios as $servicio): ?>
                        <tr>
                            <td><?php echo $servicio['id_servicio']; ?></td>
                            <td><strong><?php echo htmlspecialchars($servicio['nombre_servicio']); ?></strong></td>
                            <td><?php echo htmlspecialchars($servicio['descripcion'] ?? 'N/A'); ?></td>
                            <td class="precio">$<?php echo number_format($servicio['precio'], 0, ',', '.'); ?></td>
                            <td><?php echo $servicio['duracion_minutos'] ?? 'N/A'; ?></td>
                            <td>
                                <?php 
                                if ($servicio['activo']) {
                                    echo '<span style="background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 3px;">Activo</span>';
                                } else {
                                    echo '<span style="background: #f8d7da; color: #721c24; padding: 5px 10px; border-radius: 3px;">Inactivo</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <div class="acciones">
                                    <a href="editar_servicio.php?id=<?php echo $servicio['id_servicio']; ?>" class="btn btn-editar">Editar</a>
                                    <a href="eliminar_servicio.php?id=<?php echo $servicio['id_servicio']; ?>" class="btn btn-eliminar" onclick="return confirm('¿Estás seguro?')">Eliminar</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="vacio">
                <p>No hay servicios registrados aún.</p>
                <a href="agregar_servicio.php" class="btn btn-agregar" style="margin-top: 20px;">+ Agregar Servicio</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>