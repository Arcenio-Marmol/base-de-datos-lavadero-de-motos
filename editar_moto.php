<?php
session_start();
include 'conexion.php';

$error = '';
$moto = null;
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener lista de clientes
$sql_clientes = "SELECT id_cliente, nombre FROM clientes ORDER BY nombre ASC";
$resultado_clientes = mysqli_query($conexion, $sql_clientes);
$clientes = mysqli_fetch_all($resultado_clientes, MYSQLI_ASSOC);

// Obtener datos de la moto
if ($id > 0) {
    $sql = "SELECT * FROM motos WHERE id_moto = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $moto = mysqli_fetch_assoc($resultado);
    
    if (!$moto) {
        $error = "Moto no encontrada";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $id_cliente = intval($_POST['id_cliente']);
    $placa = strtoupper(trim($_POST['placa']));
    $marca = trim($_POST['marca']);
    $modelo = trim($_POST['modelo']);
    $color = trim($_POST['color']);
    
    // Validaciones
    if (empty($id_cliente)) {
        $error = "Debes seleccionar un cliente";
    } elseif (empty($placa)) {
        $error = "La placa es requerida";
    } elseif (empty($marca)) {
        $error = "La marca es requerida";
    } else {
        // Verificar si la placa ya existe en otra moto
        $sql_verificar = "SELECT id_moto FROM motos WHERE placa = ? AND id_moto != ?";
        $stmt = mysqli_prepare($conexion, $sql_verificar);
        mysqli_stmt_bind_param($stmt, "si", $placa, $id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($resultado) > 0) {
            $error = "Esta placa ya está registrada en otra moto";
        } else {
            // Actualizar moto
            $sql = "UPDATE motos SET id_cliente = ?, placa = ?, marca = ?, modelo = ?, color = ? WHERE id_moto = ?";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "issssi", $id_cliente, $placa, $marca, $modelo, $color, $id);
            
            if (mysqli_stmt_execute($stmt)) {
                header("Location: motos.php?mensaje=Moto actualizada exitosamente");
                exit();
            } else {
                $error = "Error al actualizar la moto: " . mysqli_error($conexion);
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
    <title>Editar Moto</title>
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
        <h1>✏️ Editar Moto</h1>
        
        <?php if ($error): ?>
            <div class="mensaje error">
                ⚠️ <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($moto): ?>
            <form method="POST" class="formulario">
                <input type="hidden" name="id" value="<?php echo $moto['id_moto']; ?>">
                
                <div class="grupo">
                    <label for="id_cliente">Cliente *</label>
                    <select id="id_cliente" name="id_cliente" required>
                        <?php foreach ($clientes as $cliente): ?>
                            <option value="<?php echo $cliente['id_cliente']; ?>" 
                                <?php echo $cliente['id_cliente'] == $moto['id_cliente'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cliente['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="grupo">
                    <label for="placa">Placa *</label>
                    <input type="text" id="placa" name="placa" required 
                        value="<?php echo htmlspecialchars($moto['Placa']); ?>" 
                        style="text-transform: uppercase;">
                </div>
                
                <div class="grupo">
                    <label for="marca">Marca *</label>
                    <input type="text" id="marca" name="marca" required
                        value="<?php echo htmlspecialchars($moto['Marca']); ?>">
                </div>
                
                <div class="grupo">
                    <label for="modelo">Modelo</label>
                    <input type="text" id="modelo" name="modelo"
                        value="<?php echo htmlspecialchars($moto['Modelo']); ?>">
                </div>
                
                <div class="grupo">
                    <label for="color">Color</label>
                    <input type="text" id="color" name="color"
                        value="<?php echo htmlspecialchars($moto['Color']); ?>">
                </div>
                
                <div class="botones">
                    <button type="submit" class="btn btn-enviar">✓ Guardar Cambios</button>
                    <a href="motos.php" class="btn btn-cancelar">✕ Cancelar</a>
                </div>
            </form>
        <?php else: ?>
            <p style="color: #666; text-align: center; padding: 20px;">No se encontró la moto.</p>
            <a href="motos.php" class="btn btn-cancelar" style="display: block; width: 100%; text-align: center;">← Volver</a>
        <?php endif; ?>
    </div>
</body>
</html>