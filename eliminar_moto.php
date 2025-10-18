<?php
session_start();
include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Verificar que la moto exista
    $sql_verificar = "SELECT id_moto FROM motos WHERE id_moto = ?";
    $stmt = mysqli_prepare($conexion, $sql_verificar);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($resultado) > 0) {
        // Eliminar la moto
        $sql = "DELETE FROM motos WHERE id_moto = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: motos.php?mensaje=Moto eliminada exitosamente");
        } else {
            header("Location: motos.php?mensaje=Error al eliminar la moto");
        }
    } else {
        header("Location: motos.php?mensaje=Moto no encontrada");
    }
} else {
    header("Location: motos.php");
}
exit();
?>