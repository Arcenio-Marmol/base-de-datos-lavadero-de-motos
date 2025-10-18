<?php
session_start();
include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Verificar que el cliente exista
    $sql_verificar = "SELECT id_cliente FROM clientes WHERE id_cliente = ?";
    $stmt = mysqli_prepare($conexion, $sql_verificar);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($resultado) > 0) {
        // Eliminar el cliente (CASCADE eliminará también sus motos)
        $sql = "DELETE FROM clientes WHERE id_cliente = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: clientes.php?mensaje=Cliente eliminado exitosamente");
        } else {
            header("Location: clientes.php?mensaje=Error al eliminar el cliente");
        }
    } else {
        header("Location: clientes.php?mensaje=Cliente no encontrado");
    }
} else {
    header("Location: clientes.php");
}
exit();
?>