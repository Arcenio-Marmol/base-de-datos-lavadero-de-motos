<?php
session_start();
include 'conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre_insumo = trim($_POST['nombre_insumo'] ?? '');
    $unidad_medida = trim($_POST['unidad_medida'] ?? '');
    $cantidad_disponible = floatval($_POST['cantidad_disponible'] ?? 0);
    $precio_unitario = floatval($_POST['precio_unitario'] ?? 0);
    $stock_minimo = floatval($_POST['stock_minimo'] ?? 0);

    if (empty($nombre_insumo)) {
        $error = "El nombre del insumo es requerido";
    } elseif (empty($unidad_medida)) {
        $error = "La unidad de medida es requerida";
    } elseif ($precio_unitario <= 0) {
        $error = "El precio unitario debe ser mayor a 0";
    } else {
        // Verificar si el insumo ya existe
        $sql_verificar = "SELECT id_insumo FROM insumos WHERE nombre_insumo = ?";
        $stmt = mysqli_prepare($conexion, $sql_verificar);
        mysqli_stmt_bind_param($stmt, "s", $nombre_insumo);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($resultado) > 0) {
            $error = "Este insumo ya está registrado";
        } else {
            // Insertar insumo
            $sql = "INSERT INTO insumos (nombre_insumo, unidad_medida, cantidad_disponible, precio_unitario, stock_minimo) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conexion, $sql);

            if ($stmt) {
                // Tipos: s (string), s (string), d (double/decimal), d (double/decimal), d (double/decimal)
                mysqli_stmt_bind_param($stmt, "sdddd", $nombre_insumo, $unidad_medida, $cantidad_disponible, $precio_unitario, $stock_minimo);

                if (mysqli_stmt_execute($stmt)) {
                    header("Location: insumos.php?mensaje=Insumo '$nombre_insumo' registrado exitosamente");
                    exit();
                } else {
                    $error = "Error al registrar el insumo: " . mysqli_error($conexion);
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
    <title>Agregar Insumo</title>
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
        .btn-enviar { background: #667eea; color: white; }
        .btn-cancelar { background: #999; color: white; text-decoration: none; display: flex; align-items: center; justify-content: center; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📦 Agregar Nuevo Insumo</h1>

        <?php if ($error): ?>
            <div class="mensaje error">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="formulario">
            <div class="grupo">
                <label for="nombre_insumo">Nombre del Insumo *</label>
                <input type="text" id="nombre_insumo" name="nombre_insumo" required 
                    value="<?php echo isset($_POST['nombre_insumo']) ? htmlspecialchars($_POST['nombre_insumo']) : ''; ?>"
                    placeholder="Ej: Jabón concentrado para motos">
            </div>

            <div class="fila-dos">
                <div class="grupo">
                    <label for="unidad_medida">Unidad de Medida *</label>
                    <select id="unidad_medida" name="unidad_medida" required>
                        <option value="">-- Selecciona unidad --</option>
                        <option value="litros" <?php echo isset($_POST['unidad_medida']) && $_POST['unidad_medida'] == 'litros' ? 'selected' : ''; ?>>Litros (lt)</option>
                        <option value="mililitros" <?php echo isset($_POST['unidad_medida']) && $_POST['unidad_medida'] == 'mililitros' ? 'selected' : ''; ?>>Mililitros (ml)</option>
                        <option value="kilogramos" <?php echo isset($_POST['unidad_medida']) && $_POST['unidad_medida'] == 'kilogramos' ? 'selected' : ''; ?>>Kilogramos (kg)</option>
                        <option value="gramos" <?php echo isset($_POST['unidad_medida']) && $_POST['unidad_medida'] == 'gramos' ? 'selected' : ''; ?>>Gramos (gr)</option>
                        <option value="unidades" <?php echo isset($_POST['unidad_medida']) && $_POST['unidad_medida'] == 'unidades' ? 'selected' : ''; ?>>Unidades (u)</option>
                    </select>
                </div>
                <div class="grupo">
                    <label for="precio_unitario">Costo Unitario ($) *</label>
                    <input type="number" id="precio_unitario" name="precio_unitario" required step="0.01" min="0"
                        value="<?php echo isset($_POST['precio_unitario']) ? htmlspecialchars($_POST['precio_unitario']) : ''; ?>"
                        placeholder="Ej: 8000.00">
                </div>
            </div>

            <div class="fila-dos">
                <div class="grupo">
                    <label for="cantidad_disponible">Cantidad Inicial *</label>
                    <input type="number" id="cantidad_disponible" name="cantidad_disponible" required step="0.01" min="0"
                        value="<?php echo isset($_POST['cantidad_disponible']) ? htmlspecialchars($_POST['cantidad_disponible']) : ''; ?>"
                        placeholder="Ej: 50.00">
                </div>
                <div class="grupo">
                    <label for="stock_minimo">Stock Mínimo (Alerta)</label>
                    <input type="number" id="stock_minimo" name="stock_minimo" step="0.01" min="0"
                        value="<?php echo isset($_POST['stock_minimo']) ? htmlspecialchars($_POST['stock_minimo']) : ''; ?>"
                        placeholder="Ej: 10.00">
                </div>
            </div>

            <div class="botones">
                <button type="submit" class="btn btn-enviar">✓ Guardar Insumo</button>
                <a href="insumos.php" class="btn btn-cancelar">✕ Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>