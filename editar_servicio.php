<?php
session_start();
include 'conexion.php';

$error = '';
$servicio = null;
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener datos del servicio
if ($id > 0) {
    $sql = "SELECT * FROM servicios WHERE id_servicio = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $servicio = mysqli_fetch_assoc($resultado);
    
    if (!$servicio) {
        $error = "Servicio no encontrado";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $nombre_servicio = trim($_POST['nombre_servicio'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = floatval($_POST['precio'] ?? 0);
    $duracion_minutos = intval($_POST['duracion_minutos'] ?? 0);
    $activo = isset($_POST['activo']) ? 1 : 0;
    
    if (empty($nombre_servicio)) {
        $error = "El nombre del servicio es requerido";
    } elseif ($precio <= 0) {
        $error = "El precio debe ser mayor a 0";
    } else {
        // Verificar si el nombre ya existe en otro servicio
        $sql_verificar = "SELECT id_servicio FROM servicios WHERE nombre_servicio = ? AND id_servicio != ?";
        $stmt = mysqli_prepare($conexion, $sql_verificar);
        mysqli_stmt_bind_param($stmt, "si", $nombre_servicio, $id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($resultado) > 0) {
            $error = "Este nombre de servicio ya está registrado";
        } else {
            // Actualizar servicio
            $sql = "UPDATE servicios SET nombre_servicio = ?, descripcion = ?, precio = ?, duracion_minutos = ?, activo = ? 
                    WHERE id_servicio = ?";
            $stmt = mysqli_prepare($conexion, $sql);
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssdiii", $nombre_servicio, $descripcion, $precio, $duracion_minutos, $activo, $id);
                
                if (mysqli_stmt_execute($stmt)) {
                    header("Location: servicios.php?mensaje=Servicio actualizado exitosamente");
                    exit();
                } else {
                    $error = "Error al actualizar el servicio: " . mysqli_error($conexion);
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
    <title>Editar Servicio</title>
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
            max-width: 500px;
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
        
        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
        }
        
        input:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .fila-dos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .checkbox-group input {
            width: auto;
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
            background: #4CAF50;
            color: white;
        }
        
        .btn-enviar:hover {
            background: #45a049;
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
        <h1>✏️ Editar Servicio</h1>
        
        <?php if ($error): ?>
            <div class="mensaje error">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($servicio): ?>
            <form method="POST" action="" class="formulario">
                <input type="hidden" name="id" value="<?php echo $servicio['id_servicio']; ?>">
                
                <div class="grupo">
                    <label for="nombre_servicio">Nombre del Servicio *</label>
                    <input type="text" id="nombre_servicio" name="nombre_servicio" required 
                        value="<?php echo htmlspecialchars($servicio['nombre_servicio']); ?>">
                </div>
                
                <div class="grupo">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion"><?php echo htmlspecialchars($servicio['descripcion'] ?? ''); ?></textarea>
                </div>
                
                <div class="fila-dos">
                    <div class="grupo">
                        <label for="precio">Precio ($) *</label>
                        <input type="number" id="precio" name="precio" required step="0.01" min="0"
                            value="<?php echo $servicio['precio']; ?>">
                    </div>
                    
                    <div class="grupo">
                        <label for="duracion_minutos">Duración (minutos)</label>
                        <input type="number" id="duracion_minutos" name="duracion_minutos" min="0"
                            value="<?php echo $servicio['duracion_minutos'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" id="activo" name="activo" 
                        <?php echo $servicio['activo'] ? 'checked' : ''; ?>>
                    <label for="activo" style="margin: 0;">Servicio Activo</label>
                </div>
                
                <div class="botones">
                    <button type="submit" class="btn btn-enviar">✓ Guardar Cambios</button>
                    <a href="servicios.php" class="btn btn-cancelar">✕ Cancelar</a>
                </div>
            </form>
        <?php else: ?>
            <p style="color: #666; text-align: center; padding: 20px;">No se encontró el servicio.</p>
            <a href="servicios.php" class="btn btn-cancelar" style="display: block; width: 100%; text-align: center;">← Volver</a>
        <?php endif; ?>
    </div>
</body>
</html>