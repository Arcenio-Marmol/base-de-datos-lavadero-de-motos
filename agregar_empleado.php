<?php
session_start();
include 'conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $cedula = trim($_POST['cedula'] ?? '');
    $cargo = trim($_POST['cargo'] ?? '');
    $turno = trim($_POST['turno'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $fecha_contratacion = trim($_POST['fecha_contratacion'] ?? '');
    
    if (empty($nombre)) {
        $error = "El nombre es requerido";
    } elseif (empty($cedula)) {
        $error = "La cédula es requerida";
    } elseif (empty($cargo)) {
        $error = "El cargo es requerido";
    } elseif (empty($turno)) {
        $error = "El turno es requerido";
    } elseif (empty($fecha_contratacion)) {
        $error = "La fecha de contratación es requerida";
    } else {
        // Verificar si la cédula ya existe
        $sql_verificar = "SELECT id_empleado FROM empleados WHERE cedula = ?";
        $stmt = mysqli_prepare($conexion, $sql_verificar);
        mysqli_stmt_bind_param($stmt, "s", $cedula);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($resultado) > 0) {
            $error = "Esta cédula ya está registrada";
        } else {
            // Insertar empleado
            $sql = "INSERT INTO empleados (nombre, cedula, cargo, turno, telefono, fecha_contratacion, activo) 
                    VALUES (?, ?, ?, ?, ?, ?, 1)";
            $stmt = mysqli_prepare($conexion, $sql);
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssssss", $nombre, $cedula, $cargo, $turno, $telefono, $fecha_contratacion);
                
                if (mysqli_stmt_execute($stmt)) {
                    header("Location: empleados.php?mensaje=Empleado agregado exitosamente");
                    exit();
                } else {
                    $error = "Error al registrar el empleado: " . mysqli_error($conexion);
                }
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
    <title>Agregar Empleado</title>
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
            max-width: 600px;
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
        
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        
        .fila-dos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .botones {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 10px;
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
</head>
<body>
    <div class="container">
        <h1>👨‍💼 Agregar Nuevo Empleado</h1>
        
        <?php if ($error): ?>
            <div class="mensaje error">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="formulario">
            <div class="grupo">
                <label for="nombre">Nombre Completo *</label>
                <input type="text" id="nombre" name="nombre" required 
                    value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>"
                    placeholder="Ej: Juan Pérez">
            </div>
            
            <div class="fila-dos">
                <div class="grupo">
                    <label for="cedula">Cédula *</label>
                    <input type="text" id="cedula" name="cedula" required 
                        value="<?php echo isset($_POST['cedula']) ? htmlspecialchars($_POST['cedula']) : ''; ?>"
                        placeholder="Ej: 1234567890">
                </div>
                
                <div class="grupo">
                    <label for="telefono">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono"
                        value="<?php echo isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : ''; ?>"
                        placeholder="Ej: 3101234567">
                </div>
            </div>
            
            <div class="fila-dos">
                <div class="grupo">
                    <label for="cargo">Cargo *</label>
                    <select id="cargo" name="cargo" required>
                        <option value="">-- Selecciona un cargo --</option>
                        <option value="Lavador" <?php echo isset($_POST['cargo']) && $_POST['cargo'] == 'Lavador' ? 'selected' : ''; ?>>Lavador</option>
                        <option value="Supervisor" <?php echo isset($_POST['cargo']) && $_POST['cargo'] == 'Supervisor' ? 'selected' : ''; ?>>Supervisor</option>
                        <option value="Gerente" <?php echo isset($_POST['cargo']) && $_POST['cargo'] == 'Gerente' ? 'selected' : ''; ?>>Gerente</option>
                        <option value="Administrativo" <?php echo isset($_POST['cargo']) && $_POST['cargo'] == 'Administrativo' ? 'selected' : ''; ?>>Administrativo</option>
                    </select>
                </div>
                
                <div class="grupo">
                    <label for="turno">Turno *</label>
                    <select id="turno" name="turno" required>
                        <option value="">-- Selecciona un turno --</option>
                        <option value="Mañana" <?php echo isset($_POST['turno']) && $_POST['turno'] == 'Mañana' ? 'selected' : ''; ?>>Mañana</option>
                        <option value="Tarde" <?php echo isset($_POST['turno']) && $_POST['turno'] == 'Tarde' ? 'selected' : ''; ?>>Tarde</option>
                        <option value="Noche" <?php echo isset($_POST['turno']) && $_POST['turno'] == 'Noche' ? 'selected' : ''; ?>>Noche</option>
                    </select>
                </div>
            </div>
            
            <div class="grupo">
                <label for="fecha_contratacion">Fecha de Contratación *</label>
                <input type="date" id="fecha_contratacion" name="fecha_contratacion" required 
                    value="<?php echo isset($_POST['fecha_contratacion']) ? htmlspecialchars($_POST['fecha_contratacion']) : ''; ?>">
            </div>
            
            <div class="botones">
                <button type="submit" class="btn btn-enviar">✓ Guardar Empleado</button>
                <a href="empleados.php" class="btn btn-cancelar">✕ Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>