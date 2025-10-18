<?php
session_start();
include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // 1. Verificar si el insumo tiene registros de consumo
    $sql_consumo = "SELECT COUNT(*) FROM consumo_insumos WHERE id_insumo = ?";
    $stmt_consumo = mysqli_prepare($conexion, $sql_consumo);
    mysqli_stmt_bind_param($stmt_consumo, "i", $id);
    mysqli_stmt_execute($stmt_consumo);
    $resultado_consumo = mysqli_stmt_get_result($stmt_consumo);
    $fila_consumo = mysqli_fetch_row($resultado_consumo);

    if ($fila_consumo[0] > 0) {
        // Bloquear si hay registros de consumo para mantener la integridad de reportes
        header("Location: insumos.php?mensaje=Error: No se puede eliminar. El insumo tiene $fila_consumo[0] registros de consumo asociados.");
        exit();
    }
    
    // 2. Si no hay consumo, proceder a eliminar
    $sql = "DELETE FROM insumos WHERE id_insumo = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: insumos.php?mensaje=Insumo eliminado exitosamente");
        } else {
            header("Location: insumos.php?mensaje=Error al eliminar el insumo: " . mysqli_error($conexion));
        }
    } else {
        header("Location: insumos.php?mensaje=Error al preparar la consulta.");
    }

} else {
    header("Location: insumos.php");
}
exit();
?>