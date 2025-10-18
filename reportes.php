<?php
session_start();
include 'conexion.php';

$error = '';
$resultados = null;
$fecha_inicio = '';
$fecha_fin = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha_inicio = trim($_POST['fecha_inicio'] ?? '');
    $fecha_fin = trim($_POST['fecha_fin'] ?? '');

    if (empty($fecha_inicio) || empty($fecha_fin)) {
        $error = "Ambas fechas son requeridas para generar el reporte.";
    } elseif ($fecha_inicio > $fecha_fin) {
        $error = "La fecha de inicio no puede ser posterior a la fecha de fin.";
    } else {
        // Ejecutar el Procedimiento Almacenado
        // Es importante usar mysqli_real_escape_string para sanear los datos
        $fecha_inicio_segura = mysqli_real_escape_string($conexion, $fecha_inicio);
        $fecha_fin_segura = mysqli_real_escape_string($conexion, $fecha_fin);

        // La llamada al procedimiento
        $sql = "CALL sp_calcular_ganancias('$fecha_inicio_segura', '$fecha_fin_segura')";
        
        // El resultado de un CALL necesita una gestión específica para limpiar la conexión
        if ($resultado = mysqli_query($conexion, $sql)) {
            $fila = mysqli_fetch_assoc($resultado);
            $resultados = $fila; // Guardamos los resultados
            
            // Limpiamos la conexión para que funcione en futuras consultas
            // Esto es crucial después de usar CALL o SP
            while(mysqli_more_results($conexion)) {
                mysqli_next_result($conexion);
            }

        } else {
            $error = "Error al ejecutar el reporte: " . mysqli_error($conexion);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes de Ingresos y Ganancias</title>
    <style>
        /* Estilos generales */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); }
        h1 { color: #333; margin-bottom: 20px; border-bottom: 2px solid #667eea; padding-bottom: 15px; }
        .btn-volver { background: #999; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        .btn-volver:hover { background: #777; }
        
        .formulario-reporte { margin-bottom: 30px; padding: 20px; border: 1px solid #ddd; border-radius: 5px; background: #fafafa; }
        .formulario-reporte .fila-fechas { display: grid; grid-template-columns: 1fr 1fr auto; gap: 15px; align-items: flex-end; }
        .formulario-reporte label { display: block; margin-bottom: 5px; font-weight: bold; }
        .formulario-reporte input[type="date"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-generar { background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-generar:hover { background: #5568d3; }

        .resultados-grid {
            margin-top: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }
        .card {
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .card h3 { font-size: 16px; color: #555; margin-bottom: 5px; }
        .card p { font-size: 28px; font-weight: bold; }
        
        .card-ingresos { background-color: #e6ffe6; border-left: 5px solid #28a745; }
        .card-costos { background-color: #ffe6e6; border-left: 5px solid #dc3545; }
        .card-ganancia { background-color: #ccf2ff; border-left: 5px solid #007bff; }
        .card-lavados { background-color: #f0f0f0; border-left: 5px solid #6c757d; }
        
        .card-ingresos p, .card-ganancia p { color: #28a745; }
        .card-costos p { color: #dc3545; }
        .card-lavados p { color: #6c757d; }

        .mensaje-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 15px; margin-bottom: 20px; border-radius: 5px; }

    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="btn-volver">← Volver al Menú</a>
        <h1>📊 Reporte de Ingresos y Ganancias</h1>

        <?php if ($error): ?>
            <div class="mensaje-error">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="formulario-reporte">
            <h3>Seleccionar Rango de Fechas</h3>
            <div class="fila-fechas">
                <div>
                    <label for="fecha_inicio">Fecha de Inicio *</label>
                    <input type="date" id="fecha_inicio" name="fecha_inicio" required 
                        value="<?php echo htmlspecialchars($fecha_inicio); ?>">
                </div>
                <div>
                    <label for="fecha_fin">Fecha de Fin *</label>
                    <input type="date" id="fecha_fin" name="fecha_fin" required 
                        value="<?php echo htmlspecialchars($fecha_fin); ?>">
                </div>
                <button type="submit" class="btn-generar">Generar Reporte</button>
            </div>
        </form>

        <?php if ($resultados && !$error): ?>
            <h2>Resultados del Reporte</h2>
            <p style="text-align: center; margin-bottom: 20px; font-size: 1.1em; color: #555;">
                Periodo: **<?php echo date('d/m/Y', strtotime($fecha_inicio)); ?>** al **<?php echo date('d/m/Y', strtotime($fecha_fin)); ?>**
            </p>
            
            <div class="resultados-grid">
                
                <div class="card card-lavados">
                    <h3>Lavados Totales</h3>
                    <p><?php echo number_format($resultados['total_lavados'] ?? 0); ?></p>
                </div>
                
                <div class="card card-ingresos">
                    <h3>Ingresos Totales</h3>
                    <p>$<?php echo number_format($resultados['ingresos_totales'] ?? 0, 0, ',', '.'); ?></p>
                </div>

                <div class="card card-costos">
                    <h3>Costos de Insumos</h3>
                    <p>$<?php echo number_format($resultados['costos_insumos'] ?? 0, 0, ',', '.'); ?></p>
                </div>
                
                <div class="card card-ganancia">
                    <h3>Ganancia Neta</h3>
                    <p>$<?php echo number_format($resultados['ganancia_neta'] ?? 0, 0, ',', '.'); ?></p>
                </div>
                
            </div>
            
        <?php elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && !$error): ?>
            <div style="text-align: center; padding: 30px; background: #fff; border-radius: 8px;">
                No se encontraron datos para el rango de fechas seleccionado.
            </div>
        <?php endif; ?>

    </div>
</body>
</html>