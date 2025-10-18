<?php
session_start();
include 'conexion.php';

$error = '';
$insumo = null;
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener datos del insumo
if ($id > 0) {
    $sql = "SELECT * FROM insumos WHERE id_insumo = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $insumo = mysqli_fetch_assoc($resultado);

    if (!$insumo) {
        $error = "Insumo no encontrado";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $nombre_insumo = trim($_POST['nombre_insumo'] ?? '');
    $unidad_medida = trim($_POST['unidad_medida'] ?? '');
    $cantidad_disponible = floatval($_POST['cantidad_disponible'] ?? 0);
    $precio_unitario = floatval($_POST['precio_unitario'] ?? 0);
    $stock_minimo = floatval($_POST['stock_minimo'] ?? 0);
    
    // Si no se encontró el insumo en el GET inicial, lo recuperamos del POST
    if (!$insumo && $id > 0) {
        $sql = "SELECT * FROM insumos WHERE id_insumo = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $insumo = mysqli_fetch_assoc($resultado);
    }
    
    if (empty($nombre_insumo)) {
        $error = "El nombre del insumo es requerido";
    } elseif (empty($unidad_medida)) {
        $error = "La unidad de medida es requerida";
    } elseif ($precio_unitario <= 0) {
        $error = "El precio unitario debe ser mayor a 0";
    } else {
        // Verificar si el nombre ya existe en otro insumo
        $sql_verificar = "SELECT id_insumo FROM insumos WHERE nombre_insumo = ? AND id_insumo != ?";
        $stmt = mysqli_prepare($conexion, $sql_verificar);
        mysqli_stmt_bind_param($stmt, "si", $nombre_insumo, $id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($resultado) > 0) {
            $error = "Este nombre de insumo ya está registrado";
        } else {
            // Actualizar insumo
            $sql = "UPDATE insumos SET nombre_insumo = ?, unidad_medida = ?, cantidad_disponible = ?, precio_unitario = ?, stock_minimo = ?
                    WHERE id_insumo = ?";
            $stmt = mysqli_prepare($conexion, $sql);

            if ($stmt) {
                // Tipos: s (string), s (string), d (double/decimal), d (double/decimal), d (double/decimal), i (integer)
                mysqli_stmt_bind_param($stmt, "sddddi", $nombre_insumo, $unidad_medida, $cantidad_disponible, $precio_unitario, $stock_minimo, $id);

                if (mysqli_stmt_execute($stmt)) {
                    header("Location: insumos.php?mensaje=Insumo actualizado exitosamente");
                    exit();
                } else {
                    $error = "Error al actualizar el insumo: " . mysqli_error($conexion);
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
    <title>Editar Insumo</title>
    <style>
        /* Estilos generales del formulario (omitidos para brevedad) */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); }
        h1 { color: #333; margin-bottom: 20px; border-bottom: 2px solid #667eea; padding-bottom: 15px; }
        .formulario { display: flex; flex-direction: column; }
        .grupo { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; color: #333; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; font-family: inherit; }
        .fila-dos { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .botones { display: flex; gap: 10px; justify-content: center; margin-top: 10px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; transition: 0.3s; flex: 1; }
        .btn-enviar { background: #4CAF50; color: white; }
        .btn-cancelar { background: #999; color: white; text-decoration: none; display: flex; align-items: center; justify-content: center; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Editar Insumo</h1>

        <?php if ($error): ?>
            <div class="mensaje error">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($insumo): ?>
            <form method="POST" action="" class="formulario">
                <input type="hidden" name="id" value="<?php echo $insumo['id_insumo']; ?>">

                <div class="grupo">
                    <label for="nombre_insumo">Nombre del Insumo *</label>
                    <input type="text" id="nombre_insumo" name="nombre_insumo" required 
                        value="<?php echo htmlspecialchars($insumo['nombre_insumo']); ?>">
                </div>

                <div class="fila-dos">
                    <div class="grupo">
                        <label for="unidad_medida">Unidad de Medida *</label>
                        <select id="unidad_medida" name="unidad_medida" required>
                            <option value="litros" <?php echo $insumo['unidad_medida'] == 'litros' ? 'selected' : ''; ?>>Litros (lt)</option>
                            <option value="mililitros" <?php echo $insumo['unidad_medida'] == 'mililitros' ? 'selected' : ''; ?>>Mililitros (ml)</option>
                            <option value="kilogramos" <?php echo $insumo['unidad_medida'] == 'kilogramos' ? 'selected' : ''; ?>>Kilogramos (kg)</option>
                            <option value="gramos" <?php echo $insumo['unidad_medida'] == 'gramos' ? 'selected' : ''; ?>>Gramos (gr)</option>
                            <option value="unidades" <?php echo $insumo['unidad_medida'] == 'unidades' ? 'selected' : ''; ?>>Unidades (u)</option>
                        </select>
                    </div>
                    <div class="grupo">
                        <label for="precio_unitario">Costo Unitario ($) *</label>
                        <input type="number" id="precio_unitario" name="precio_unitario" required step="0.01" min="0"
                            value="<?php echo htmlspecialchars($insumo['precio_unitario']); ?>">
                    </div>
                </div>

                <div class="fila-dos">
                    <div class="grupo">
                        <label for="cantidad_disponible">Stock Actual *</label>
                        <input type="number" id="cantidad_disponible" name="cantidad_disponible" required step="0.01" min="0"
                            value="<?php echo htmlspecialchars($insumo['cantidad_disponible']); ?>">
                    </div>
                    <div class="grupo">
                        <label for="stock_minimo">Stock Mínimo (Alerta)</label>
                        <input type="number" id="stock_minimo" name="stock_minimo" step="0.01" min="0"
                            value="<?php echo htmlspecialchars($insumo['stock_minimo']); ?>">
                    </div>
                </div>

                <div class="botones">
                    <button type="submit" class="btn btn-enviar">✓ Guardar Cambios</button>
                    <a href="insumos.php" class="btn btn-cancelar">✕ Cancelar</a>
                </div>
            </form>
        <?php else: ?>
            <p style="color: #666; text-align: center; padding: 20px;">No se encontró el insumo.</p>
            <a href="insumos.php" class="btn btn-cancelar" style="display: block; width: 100%; text-align: center;">← Volver</a>
        <?php endif; ?>
    </div>
</body>
</html>