<?php
session_start();
include 'conexion.php';

// Obtener todos los lavados con información relacionada
$sql = "SELECT l.*, 
               c.nombre as cliente_nombre, 
               m.placa, 
               m.marca, 
               m.modelo,
               s.nombre_servicio, 
               e.nombre as empleado_nombre
        FROM lavados l
        INNER JOIN motos m ON l.id_moto = m.id_moto
        INNER JOIN clientes c ON m.id_cliente = c.id_cliente
        INNER JOIN servicios s ON l.id_servicio = s.id_servicio
        INNER JOIN empleados e ON l.id_empleado = e.id_empleado
        ORDER BY l.fecha DESC, l.hora DESC";

$resultado = mysqli_query($conexion, $sql);
$lavados = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Lavados</title>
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
            max-width: 1300px;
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
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 13px;
        }
        
        table thead {
            background: #667eea;
            color: white;
        }
        
        table th, table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        table tbody tr:hover {
            background: #f9f9f9;
        }
        
        .estado {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            text-align: center;
            font-weight: bold;
        }
        
        .completado {
            background: #d4edda;
            color: #155724;
        }
        
        .pendiente {
            background: #fff3cd;
            color: #856404;
        }
        
        .en-proceso {
            background: #cfe2ff;
            color: #084298;
        }
        
        .precio {
            color: #27ae60;
            font-weight: bold;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💧 Registrar Lavados</h1>
            <div>
                <a href="agregar_lavado.php" class="btn btn-agregar">+ Registrar Nuevo Lavado</a>
                <a href="index.php" class="btn btn-volver">← Volver</a>
            </div>
        </div>
        
        <?php
        if (isset($_GET['mensaje'])) {
            echo '<div class="mensaje mensaje-exito">' . htmlspecialchars($_GET['mensaje']) . '</div>';
        }
        ?>
        
        <?php if (count($lavados) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Moto (Placa)</th>
                        <th>Servicio</th>
                        <th>Empleado</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Total</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lavados as $lavado): ?>
                        <tr>
                            <td><?php echo $lavado['id_lavado']; ?></td>
                            <td><?php echo htmlspecialchars($lavado['cliente_nombre']); ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($lavado['placa']); ?></strong>
                                <br><small><?php echo htmlspecialchars($lavado['marca'] . ' ' . $lavado['modelo']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($lavado['nombre_servicio']); ?></td>
                            <td><?php echo htmlspecialchars($lavado['empleado_nombre']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($lavado['Fecha'])); ?></td>
                            <td><?php echo date('H:i', strtotime($lavado['Hora'])); ?></td>
                            <td class="precio">$<?php echo number_format($lavado['Total'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="Estado <?php echo strtolower(str_replace(' ', '-', $lavado['Estado'])); ?>">
                                    <?php echo htmlspecialchars($lavado['Estado']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="vacio">
                <p>No hay lavados registrados aún.</p>
                <a href="agregar_lavado.php" class="btn btn-agregar" style="margin-top: 20px;">+ Registrar Nuevo Lavado</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>