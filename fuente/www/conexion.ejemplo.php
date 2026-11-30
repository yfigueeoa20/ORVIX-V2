<?php
$host = "127.0.0.1";
$usuario = "TU_USUARIO";
$contrasena = "TU_CONTRASENA";
$base_datos = "orvix_db";

$conexion = new mysqli(
    $host,
    $usuario,
    $contrasena,
    $base_datos,
    3306
);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>
