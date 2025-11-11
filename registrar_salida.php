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

// Verificamos si se envió el formulario por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtenemos los datos del formulario
    $producto_id = intval($_POST["producto_id"]);
    $cantidad = intval($_POST["cantidad"]);

    if ($producto_id > 0 && $cantidad > 0) {
        $sql_check = "SELECT stock FROM productos WHERE id = ?";
        $stmt_check = $conexion->prepare($sql_check);
        $stmt_check->bind_param("i", $producto_id);
        $stmt_check->execute();
        $result = $stmt_check->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stock_actual = $row["stock"];
            
            if ($stock_actual >= $cantidad) {
                $sql = "UPDATE productos SET stock = stock - ? WHERE id = ?";
                $stmt = $conexion->prepare($sql);
                $stmt->bind_param("ii", $cantidad, $producto_id);
                
                if ($stmt->execute()) {
                    header("Location: index.php?mensaje=Salida registrada.");
                    exit;
                } else {
                    header("Location: index.php?error=Error al registrar la salida");
                    exit;
                }
                $stmt->close();
            } else {
                header("Location: index.php?error=Stock insuficiente para la salida");
                exit;
            }
        } else {
            header("Location: index.php?error=Producto no encontrado");
            exit;
        }
        $stmt_check->close();
    } else {
        header("Location: index.php?error=Datos inválidos para la salida");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}

// Cerramos la conexión
$conexion->close();
?>