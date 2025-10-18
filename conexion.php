<?php
// ============================================
// ARCHIVO: conexion.php
// Conexión a la base de datos MySQL
// ============================================

// Configuración de la conexión
$servidor = "localhost";
$usuario = "root";
$contraseña = "";
$base_datos = "lavadero_motos_db";

// Crear conexión
$conexion = mysqli_connect($servidor, $usuario, $contraseña, $base_datos);

// Verificar la conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Configurar el charset a UTF-8
mysqli_set_charset($conexion, "utf8mb4");

// Variable global para usar en todo el proyecto
$GLOBALS['conexion'] = $conexion;

?>