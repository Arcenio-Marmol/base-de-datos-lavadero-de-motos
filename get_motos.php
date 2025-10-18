<?php
session_start();
include 'conexion.php';

header('Content-Type: application/json');

$id_cliente = isset($_GET['id_cliente']) ? intval($_GET['id_cliente']) : 0;

if ($id_cliente > 0) {
    $sql = "SELECT id_moto, placa, marca, modelo FROM motos WHERE id_cliente = ? ORDER BY placa ASC";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_cliente);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $motos = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    
    echo json_encode($motos);
} else {
    echo json_encode([]);
}
?>