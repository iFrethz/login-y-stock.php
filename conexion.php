<?php
$host = "localhost";
$usuario = "root";
$clave = "";
$base_datos = "mi_tienda";

$conexion = new mysqli($host, $usuario, $clave, $base_datos);

if ($conexion->connect_error) {
    die("❌ Error al conectar con la base de datos: " . $conexion->connect_error);
}

?>
