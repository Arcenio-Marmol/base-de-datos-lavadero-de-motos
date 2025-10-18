<?php
session_start();
include 'conexion.php';

$error = '';
$cliente = null;

// Obtener el ID del cliente
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $sql = "SELECT * FROM clientes WHERE id_cliente = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $cliente = mysqli_fetch_assoc($resultado);
    
    if (!$cliente) {
        $error = "Cliente no encontrado";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $nombre = trim($_POST['nombre']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    
    // Validaciones
    if (empty($nombre)) {
        $error = "El nombre es requerido";
    } elseif (empty($telefono)) {
        $error = "El teléfono es requerido";
    } elseif (strlen($telefono) < 7) {
        $error = "El teléfono debe tener al menos 7 dígitos";
    } else {
        // Verificar si el teléfono ya existe en otro cliente
        $sql_verificar = "SELECT id_cliente FROM clientes WHERE telefono = ? AND id_cliente != ?";
        $stmt = mysqli_prepare($conexion, $sql_verificar);
        mysqli_stmt_bind_param($stmt, "si", $telefono, $id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($resultado) > 0) {
            $error = "Este teléfono ya está registrado en otro cliente";
        } else {
            // Actualizar cliente
            $sql = "UPDATE clientes SET nombre = ?, telefono = ?, direccion = ? WHERE id_cliente = ?";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "sssi", $nombre, $telefono, $direccion, $id);
            
            if (mysqli_stmt_execute($stmt)) {
                header("Location: clientes.php?mensaje=Cliente actualizado exitosamente");
                exit();
            } else {
                $error = "Error al actualizar el cliente: " . mysqli_error($conexion);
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
    <title>Editar Cliente</title>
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
        
        .botones {
            display: flex;
            gap: 10px;
            justify-content: center;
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
        <h1>✏️ Editar Cliente</h1>
        
        <?php if ($error): ?>
            <div class="mensaje error">
                ⚠️ <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($cliente): ?>
            <form method="POST" class="formulario">
                <input type="hidden" name="id" value="<?php echo $cliente['id_cliente']; ?>">
                
                <div class="grupo">
                    <label for="nombre">Nombre Completo *</label>
                    <input type="text" id="nombre" name="nombre" required value="<?php echo htmlspecialchars($cliente['nombre']); ?>">
                </div>
                
                <div class="grupo">
                    <label for="telefono">Teléfono *</label>
                    <input type="tel" id="telefono" name="telefono" required value="<?php echo htmlspecialchars($cliente['telefono']); ?>">
                </div>
                
                <div class="grupo">
                    <label for="direccion">Dirección</label>
                    <textarea id="direccion" name="direccion"><?php echo htmlspecialchars($cliente['direccion']); ?></textarea>
                </div>
                
                <div class="botones">
                    <button type="submit" class="btn btn-enviar">✓ Guardar Cambios</button>
                    <a href="clientes.php" class="btn btn-cancelar">✕ Cancelar</a>
                </div>
            </form>
        <?php else: ?>
            <p style="color: #666; text-align: center; padding: 20px;">No se encontró el cliente.</p>
            <a href="clientes.php" class="btn btn-cancelar" style="display: block; width: 100%; text-align: center;">← Volver</a>
        <?php endif; ?>
    </div>
</body>
</html>