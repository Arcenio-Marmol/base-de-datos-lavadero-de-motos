<?php
session_start();
include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $sql_verificar = "SELECT id_servicio FROM servicios WHERE id_servicio = ?";
    $stmt = mysqli_prepare($conexion, $sql_verificar);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($resultado) > 0) {
        $sql = "DELETE FROM servicios WHERE id_servicio = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: servicios.php?mensaje=Servicio eliminado exitosamente");
        } else {
            header("Location: servicios.php?mensaje=Error al eliminar el servicio");
        }
    } else {
        header("Location: servicios.php?mensaje=Servicio no encontrado");
    }
} else {
    header("Location: servicios.php");
}
exit();
?>