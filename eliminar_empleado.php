<?php
session_start();
include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $sql_verificar = "SELECT id_empleado FROM empleados WHERE id_empleado = ?";
    $stmt = mysqli_prepare($conexion, $sql_verificar);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($resultado) > 0) {
        $sql = "DELETE FROM empleados WHERE id_empleado = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: empleados.php?mensaje=Empleado eliminado exitosamente");
        } else {
            header("Location: empleados.php?mensaje=Error al eliminar el empleado");
        }
    } else {
        header("Location: empleados.php?mensaje=Empleado no encontrado");
    }
} else {
    header("Location: empleados.php");
}
exit();
?>