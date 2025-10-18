<?php
session_start();
include 'conexion.php';

// 1. Obtener todos los insumos
$sql = "SELECT * FROM insumos ORDER BY nombre_insumo ASC";
$resultado = mysqli_query($conexion, $sql);
$insumos = mysqli_fetch_all($resultado, MYSQLI_ASSOC);

// 2. Obtener insumos bajo stock (Usando la VISTA que creamos)
$sql_stock = "SELECT * FROM vista_insumos_bajo_stock";
$resultado_stock = mysqli_query($conexion, $sql_stock);
$insumos_bajo_stock = mysqli_fetch_all($resultado_stock, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Insumos (Inventario)</title>
    <style>
        /* Estilos generales (omitidos para brevedad, usando los del proyecto) */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid #667eea; padding-bottom: 15px; }
        .header h1 { color: #333; font-size: 28px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; transition: 0.3s; }
        .btn-agregar { background: #667eea; color: white; }
        .btn-agregar:hover { background: #5568d3; }
        .btn-volver { background: #999; color: white; margin-left: 10px; }
        .btn-volver:hover { background: #777; }
        .btn-editar { background: #4CAF50; color: white; padding: 5px 10px; font-size: 12px; }
        .btn-eliminar { background: #f44336; color: white; padding: 5px 10px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table thead { background: #667eea; color: white; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .acciones { display: flex; gap: 5px; }
        .mensaje { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .mensaje-exito { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .vacio { text-align: center; padding: 40px; color: #999; }
        
        /* Estilos específicos para Insumos */
        .alerta-stock { 
            background: #ffcc00; 
            color: #333; 
            padding: 15px; 
            border-radius: 5px; 
            margin-bottom: 20px; 
            font-weight: bold;
            border: 1px solid #e0b400;
        }
        .stock-bajo {
            background-color: #f8d7da; /* Rojo claro */
            color: #a94442;
            font-weight: bold;
        }
        .stock-min {
            font-size: 0.8em;
            color: #777;
        }
        .costo {
            color: #27ae60;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📦 Gestionar Insumos (Inventario)</h1>
            <div>
                <a href="agregar_insumo.php" class="btn btn-agregar">+ Registrar Nuevo Insumo</a>
                <a href="index.php" class="btn btn-volver">← Volver</a>
            </div>
        </div>

        <?php
        if (isset($_GET['mensaje'])) {
            echo '<div class="mensaje mensaje-exito">' . htmlspecialchars($_GET['mensaje']) . '</div>';
        }
        ?>

        <?php if (count($insumos_bajo_stock) > 0): ?>
            <div class="alerta-stock">
                🚨 **¡ALERTA DE STOCK BAJO!** Tienes **<?php echo count($insumos_bajo_stock); ?>** insumos bajo el stock mínimo:
                <ul>
                    <?php foreach ($insumos_bajo_stock as $item): ?>
                        <li>
                            <?php echo htmlspecialchars($item['nombre_insumo']); ?>: Disponible: **<?php echo $item['cantidad_disponible'] . ' ' . $item['unidad_medida']; ?>**. Necesitas **<?php echo ceil($item['cantidad_a_pedir']); ?>** para reponer.
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (count($insumos) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre del Insumo</th>
                        <th>Stock Actual</th>
                        <th>Stock Mínimo</th>
                        <th>Unidad</th>
                        <th>Costo Unitario</th>
                        <th>Última Actualización</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($insumos as $insumo): ?>
                        <tr class="<?php echo $insumo['cantidad_disponible'] <= $insumo['stock_minimo'] ? 'stock-bajo' : ''; ?>">
                            <td><?php echo $insumo['id_insumo']; ?></td>
                            <td><strong><?php echo htmlspecialchars($insumo['nombre_insumo']); ?></strong></td>
                            <td><?php echo number_format($insumo['cantidad_disponible'], 2); ?></td>
                            <td><?php echo number_format($insumo['stock_minimo'], 2); ?></td>
                            <td><?php echo htmlspecialchars($insumo['unidad_medida']); ?></td>
                            <td class="costo">$<?php echo number_format($insumo['precio_unitario'], 2, ',', '.'); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($insumo['fecha_actualizacion'])); ?></td>
                            <td>
                                <div class="acciones">
                                    <a href="editar_insumo.php?id=<?php echo $insumo['id_insumo']; ?>" class="btn btn-editar">Editar</a>
                                    <a href="eliminar_insumo.php?id=<?php echo $insumo['id_insumo']; ?>" class="btn btn-eliminar" onclick="return confirm('¿Estás seguro de eliminar este insumo?')">Eliminar</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="vacio">
                <p>No hay insumos registrados en el inventario.</p>
                <a href="agregar_insumo.php" class="btn btn-agregar" style="margin-top: 20px;">+ Registrar Insumo</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>