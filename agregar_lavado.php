<?php
session_start();
include 'conexion.php';

$error = '';

// Obtener clientes
$sql_clientes = "SELECT id_cliente, nombre FROM clientes ORDER BY nombre ASC";
$resultado_clientes = mysqli_query($conexion, $sql_clientes);
$clientes = mysqli_fetch_all($resultado_clientes, MYSQLI_ASSOC);

// Obtener servicios
$sql_servicios = "SELECT id_servicio, nombre_servicio, precio FROM servicios WHERE activo = 1 ORDER BY nombre_servicio ASC";
$resultado_servicios = mysqli_query($conexion, $sql_servicios);
$servicios = mysqli_fetch_all($resultado_servicios, MYSQLI_ASSOC);

// Obtener empleados
$sql_empleados = "SELECT id_empleado, nombre FROM empleados WHERE activo = 1 ORDER BY nombre ASC";
$resultado_empleados = mysqli_query($conexion, $sql_empleados);
$empleados = mysqli_fetch_all($resultado_empleados, MYSQLI_ASSOC);

// Obtener insumos para consumo
$sql_insumos = "SELECT id_insumo, nombre_insumo, cantidad_disponible FROM insumos ORDER BY nombre_insumo ASC";
$resultado_insumos = mysqli_query($conexion, $sql_insumos);
$insumos = mysqli_fetch_all($resultado_insumos, MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_cliente = intval($_POST['id_cliente'] ?? 0);
    $id_moto = intval($_POST['id_moto'] ?? 0);
    $id_servicio = intval($_POST['id_servicio'] ?? 0);
    $id_empleado = intval($_POST['id_empleado'] ?? 0);
    $fecha = trim($_POST['fecha'] ?? '');
    $hora = trim($_POST['hora'] ?? '');
    $observaciones = trim($_POST['observaciones'] ?? '');
    
    if ($id_cliente <= 0) {
        $error = "Debes seleccionar un cliente";
    } elseif ($id_moto <= 0) {
        $error = "Debes seleccionar una moto";
    } elseif ($id_servicio <= 0) {
        $error = "Debes seleccionar un servicio";
    } elseif ($id_empleado <= 0) {
        $error = "Debes seleccionar un empleado";
    } elseif (empty($fecha)) {
        $error = "La fecha es requerida";
    } elseif (empty($hora)) {
        $error = "La hora es requerida";
    } else {
        // Obtener precio del servicio
        $sql_precio = "SELECT precio FROM servicios WHERE id_servicio = ?";
        $stmt = mysqli_prepare($conexion, $sql_precio);
        mysqli_stmt_bind_param($stmt, "i", $id_servicio);
        mysqli_stmt_execute($stmt);
        $resultado_precio = mysqli_stmt_get_result($stmt);
        $servicio_data = mysqli_fetch_assoc($resultado_precio);
        $total = $servicio_data['precio'];
        
        // Insertar lavado
        $sql_lavado = "INSERT INTO lavados (id_moto, id_servicio, id_empleado, fecha, hora, total, observaciones, estado) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, 'Completado')";
        $stmt = mysqli_prepare($conexion, $sql_lavado);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "iiissds", $id_moto, $id_servicio, $id_empleado, $fecha, $hora, $total, $observaciones);
            
            if (mysqli_stmt_execute($stmt)) {
                $id_lavado = mysqli_insert_id($conexion);
                
                // Registrar consumo de insumos si se proporcionan
                $insumos_ids = isset($_POST['insumo_id']) ? $_POST['insumo_id'] : [];
                $insumos_cantidades = isset($_POST['insumo_cantidad']) ? $_POST['insumo_cantidad'] : [];
                
                foreach ($insumos_ids as $key => $id_insumo) {
                    if (!empty($id_insumo) && !empty($insumos_cantidades[$key]) && floatval($insumos_cantidades[$key]) > 0) {
                        $id_insumo = intval($id_insumo);
                        $cantidad = floatval($insumos_cantidades[$key]);
                        
                        // Insertar consumo (el trigger calculará el costo automáticamente)
                        $sql_consumo = "INSERT INTO consumo_insumos (id_lavado, id_insumo, cantidad_usada) VALUES (?, ?, ?)";
                        $stmt_consumo = mysqli_prepare($conexion, $sql_consumo);
                        
                        if ($stmt_consumo) {
                            mysqli_stmt_bind_param($stmt_consumo, "iid", $id_lavado, $id_insumo, $cantidad);
                            mysqli_stmt_execute($stmt_consumo);
                        }
                    }
                }
                
                header("Location: lavados.php?mensaje=Lavado registrado exitosamente");
                exit();
            } else {
                $error = "Error al registrar el lavado: " . mysqli_error($conexion);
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
    <title>Registrar Lavado</title>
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
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 15px;
        }
        
        .formulario {
            display: flex;
            flex-direction: column;
        }
        
        .grupo {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        
        .fila-dos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .seccion-insumos {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        
        .seccion-insumos h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        .insumo-item {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 10px;
            margin-bottom: 10px;
            padding: 10px;
            background: white;
            border-radius: 3px;
        }
        
        .botones {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 20px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
            flex: 1;
        }
        
        .btn-enviar {
            background: #667eea;
            color: white;
        }
        
        .btn-enviar:hover {
            background: #5568d3;
        }
        
        .btn-cancelar {
            background: #999;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-cancelar:hover {
            background: #777;
        }
        
        .mensaje {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
    <script>
        function actualizarMotos() {
            const idCliente = document.getElementById('id_cliente').value;
            const selectMoto = document.getElementById('id_moto');
            
            if (idCliente > 0) {
                fetch('get_motos.php?id_cliente=' + idCliente)
                    .then(response => response.json())
                    .then(data => {
                        selectMoto.innerHTML = '<option value="">-- Selecciona una moto --</option>';
                        data.forEach(moto => {
                            selectMoto.innerHTML += '<option value="' + moto.id_moto + '">' + 
                                moto.placa + ' - ' + moto.marca + ' ' + moto.modelo + '</option>';
                        });
                    });
            } else {
                selectMoto.innerHTML = '<option value="">-- Selecciona una moto --</option>';
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>💧 Registrar Nuevo Lavado</h1>
        
        <?php if ($error): ?>
            <div class="mensaje error">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="formulario">
            <div class="grupo">
                <label for="id_cliente">Cliente *</label>
                <select id="id_cliente" name="id_cliente" required onchange="actualizarMotos()">
                    <option value="">-- Selecciona un cliente --</option>
                    <?php foreach ($clientes as $cliente): ?>
                        <option value="<?php echo $cliente['id_cliente']; ?>" 
                            <?php echo isset($_POST['id_cliente']) && $_POST['id_cliente'] == $cliente['id_cliente'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cliente['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="grupo">
                <label for="id_moto">Moto *</label>
                <select id="id_moto" name="id_moto" required>
                    <option value="">-- Selecciona una moto --</option>
                </select>
            </div>
            
            <div class="grupo">
                <label for="id_servicio">Servicio *</label>
                <select id="id_servicio" name="id_servicio" required>
                    <option value="">-- Selecciona un servicio --</option>
                    <?php foreach ($servicios as $servicio): ?>
                        <option value="<?php echo $servicio['id_servicio']; ?>" 
                            <?php echo isset($_POST['id_servicio']) && $_POST['id_servicio'] == $servicio['id_servicio'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($servicio['nombre_servicio']) . ' - $' . number_format($servicio['precio'], 0, ',', '.'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="grupo">
                <label for="id_empleado">Empleado *</label>
                <select id="id_empleado" name="id_empleado" required>
                    <option value="">-- Selecciona un empleado --</option>
                    <?php foreach ($empleados as $empleado): ?>
                        <option value="<?php echo $empleado['id_empleado']; ?>" 
                            <?php echo isset($_POST['id_empleado']) && $_POST['id_empleado'] == $empleado['id_empleado'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($empleado['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="fila-dos">
                <div class="grupo">
                    <label for="fecha">Fecha *</label>
                    <input type="date" id="fecha" name="fecha" required 
                        value="<?php echo isset($_POST['fecha']) ? $_POST['fecha'] : date('Y-m-d'); ?>">
                </div>
                
                <div class="grupo">
                    <label for="hora">Hora *</label>
                    <input type="time" id="hora" name="hora" required 
                        value="<?php echo isset($_POST['hora']) ? $_POST['hora'] : date('H:i'); ?>">
                </div>
            </div>
            
            <div class="grupo">
                <label for="observaciones">Observaciones</label>
                <textarea id="observaciones" name="observaciones" rows="3" 
                    placeholder="Ej: Sin rayones, limpieza profunda"><?php echo isset($_POST['observaciones']) ? htmlspecialchars($_POST['observaciones']) : ''; ?></textarea>
            </div>
            
            <div class="seccion-insumos">
                <h3>📦 Insumos Utilizados (Opcional)</h3>
                <?php for ($i = 0; $i < 3; $i++): ?>
                    <div class="insumo-item">
                        <select name="insumo_id[]">
                            <option value="">-- Selecciona insumo --</option>
                            <?php foreach ($insumos as $insumo): ?>
                                <option value="<?php echo $insumo['id_insumo']; ?>">
                                    <?php echo htmlspecialchars($insumo['nombre_insumo']) . ' (Disponible: ' . $insumo['cantidad_disponible'] . ')'; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" name="insumo_cantidad[]" placeholder="Cantidad" step="0.01" min="0">
                    </div>
                <?php endfor; ?>
            </div>
            
            <div class="botones">
                <button type="submit" class="btn btn-enviar">✓ Registrar Lavado</button>
                <a href="lavados.php" class="btn btn-cancelar">✕ Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>