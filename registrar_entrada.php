<?php
// Iniciamos sesión
session_start();

// Si el usuario no ha iniciado sesión, lo redirigimos al login
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

// Incluimos la conexión a la base de datos
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $producto_id = intval($_POST["producto_id"]);
    $cantidad = intval($_POST["cantidad"]);

    if ($producto_id > 0 && $cantidad > 0) {
        $sql = "UPDATE productos SET stock = stock + ? WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ii", $cantidad, $producto_id);
        
        if ($stmt->execute()) {
            header("Location: index.php?mensaje=Entrada registrada.");
            exit;
        } else {
            header("Location: index.php?error=Error al registrar la entrada");
            exit;
        }
        $stmt->close();
    } else {
        header("Location: index.php?error=Datos inválidos para la entrada");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}

// Cerramos la conexión
$conexion->close();
?>