<?php
session_start();
include 'conexion.php';

$error = '';
$mensaje = isset($_GET['mensaje']) ? htmlspecialchars($_GET['mensaje']) : '';

// Obtener empleados para el formulario
$sql_empleados = "SELECT id_empleado, nombre FROM empleados WHERE activo = 1 ORDER BY nombre ASC";
$resultado_empleados = mysqli_query($conexion, $sql_empleados);
$empleados = mysqli_fetch_all($resultado_empleados, MYSQLI_ASSOC);

// Obtener todos los turnos registrados
$sql_turnos = "SELECT t.*, e.nombre as empleado_nombre, e.cedula
               FROM turnos t
               INNER JOIN empleados e ON t.id_empleado = e.id_empleado
               ORDER BY t.fecha DESC, t.hora_entrada DESC";
$resultado_turnos = mysqli_query($conexion, $sql_turnos);
$turnos = mysqli_fetch_all($resultado_turnos, MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_empleado = intval($_POST['id_empleado'] ?? 0);
    $fecha = trim($_POST['fecha'] ?? '');
    $hora_entrada = trim($_POST['hora_entrada'] ?? '');
    $hora_salida = trim($_POST['hora_salida'] ?? '');
    $observaciones = trim($_POST['observaciones'] ?? '');
    
    if ($id_empleado <= 0) {
        $error = "Debes seleccionar un empleado.";
    } elseif (empty($fecha) || empty($hora_entrada)) {
        $error = "La fecha y la hora de entrada son requeridas.";
    } elseif (!empty($hora_salida) && $hora_salida <= $hora_entrada) {
        $error = "La hora de salida debe ser posterior a la hora de entrada.";
    } else {
        // Insertar el turno
        $sql = "INSERT INTO turnos (id_empleado, fecha, hora_entrada, hora_salida, observaciones) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conexion, $sql);
        
        if ($stmt) {
            // Manejamos la hora de salida como NULL si está vacía
            $hora_salida_db = empty($hora_salida) ? NULL : $hora_salida;
            
            // Tipos: i (integer), s (string-date), s (string-time), s (string-time), s (string-text)
            mysqli_stmt_bind_param($stmt, "issss", $id_empleado, $fecha, $hora_entrada, $hora_salida_db, $observaciones);
            
            if (mysqli_stmt_execute($stmt)) {
                header("Location: turnos.php?mensaje=Turno registrado exitosamente.");
                exit();
            } else {
                $error = "Error al registrar el turno: " . mysqli_error($conexion);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Turnos</title>
    <style>
        /* Estilos generales */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid #667eea; padding-bottom: 15px; }
        .header h1 { color: #333; font-size: 28px; }
        .btn-volver { background: #999; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-volver:hover { background: #777; }
        .mensaje-exito { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .mensaje-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 15px; margin-bottom: 20px; border-radius: 5px; }

        /* Formulario de Registro */
        .registro-turno { 
            background: #f9f9f9; 
            padding: 20px; 
            border-radius: 5px; 
            margin-bottom: 30px; 
            border: 1px dashed #ccc; 
        }
        .registro-turno h3 { color: #555; margin-bottom: 15px; }
        .registro-turno .grid-form { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 15px; 
        }
        .registro-turno label { display: block; margin-bottom: 5px; font-weight: bold; }
        .registro-turno input[type="date"], 
        .registro-turno input[type="time"], 
        .registro-turno select { 
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; 
        }
        .registro-turno textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; resize: vertical; }
        .btn-registrar { background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px; }
        .btn-registrar:hover { background: #5568d3; }

        /* Tabla de Turnos */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        table thead { background: #667eea; color: white; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .finalizado { background-color: #d4edda; }
        .pendiente { background-color: #fff3cd; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⏰ Control de Turnos</h1>
            <a href="index.php" class="btn-volver">← Volver al Menú</a>
        </div>

        <?php if ($mensaje): ?>
            <div class="mensaje-exito"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="mensaje-error">⚠️ <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="registro-turno">
            <h3>📝 Registrar Turno de Empleado</h3>
            <form method="POST" action="">
                <div class="grid-form">
                    <div>
                        <label for="id_empleado">Empleado *</label>
                        <select id="id_empleado" name="id_empleado" required>
                            <option value="">-- Selecciona empleado --</option>
                            <?php foreach ($empleados as $empleado): ?>
                                <option value="<?php echo $empleado['id_empleado']; ?>">
                                    <?php echo htmlspecialchars($empleado['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="fecha">Fecha *</label>
                        <input type="date" id="fecha" name="fecha" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div>
                        <label for="hora_entrada">Hora de Entrada *</label>
                        <input type="time" id="hora_entrada" name="hora_entrada" required value="<?php echo date('H:i'); ?>">
                    </div>
                    <div>
                        <label for="hora_salida">Hora de Salida (Opcional)</label>
                        <input type="time" id="hora_salida" name="hora_salida">
                    </div>
                    <div style="grid-column: span 2;">
                        <label for="observaciones">Observaciones</label>
                        <textarea id="observaciones" name="observaciones" rows="1" placeholder="Novedades del turno"></textarea>
                    </div>
                </div>
                <button type="submit" class="btn-registrar">✓ Registrar Turno</button>
            </form>
        </div>

        <h2>Historial de Turnos</h2>
        <?php if (count($turnos) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID Turno</th>
                        <th>Empleado</th>
                        <th>Cédula</th>
                        <th>Fecha</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($turnos as $turno): ?>
                        <tr class="<?php echo $turno['hora_salida'] ? 'finalizado' : 'pendiente'; ?>">
                            <td><?php echo $turno['id_turno']; ?></td>
                            <td><strong><?php echo htmlspecialchars($turno['empleado_nombre']); ?></strong></td>
                            <td><?php echo htmlspecialchars($turno['cedula']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($turno['fecha'])); ?></td>
                            <td><?php echo date('H:i', strtotime($turno['hora_entrada'])); ?></td>
                            <td><?php echo $turno['hora_salida'] ? date('H:i', strtotime($turno['hora_salida'])) : '---'; ?></td>
                            <td><?php echo htmlspecialchars($turno['observaciones'] ?? 'N/A'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 30px; color: #777;">
                No hay turnos registrados.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>