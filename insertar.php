<?php
include("conexion.php");

// La variable superglobal $_SERVER["REQUEST_METHOD"] indica el método usado al enviar el formulario.
// Si fue enviado con "POST", significa que el usuario presionó el botón "Guardar".
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titulo = $_POST["titulo"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];
    $imagen = $_POST["imagen"];

    if (empty($titulo) || empty($precio) || empty($stock)) {
        echo "Por favor completa todos los campos obligatorios.";
    } else {

        // Se crea una consulta SQL con “?” como marcadores de posición.
        // Esto protege el código de posibles ataques de inyección.

        $stmt = $conexion->prepare("INSERT INTO productos (titulo, precio, stock, imagen) VALUES (?, ?, ?, ?)");

        /*  
           bind_param() vincula las variables PHP a los “?” de la consulta.
           Los parámetros entre comillas indican el tipo de dato esperado:
           - s = string (texto)
           - d = double (número decimal)
           - i = integer (entero)
        */

        $stmt->bind_param("sdss", $titulo, $precio, $stock, $imagen);

        if ($stmt->execute()) {
            echo "✅ Producto agregado correctamente.";
            echo "<a href='index.php'>Ver lista de productos</a>";
        } else {
            echo "❌ Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar producto</title>
    <link rel="stylesheet" href="/web/php_bd/styles.css">

</head>

<body class="center-body">

    <main class="insert-container">
        <!-- El atributo action indica que los datos se enviarán al mismo archivo (insertar.php) -->
        <!-- method="POST" define que los datos se enviarán por POST, no visibles en la URL -->

        <form action="insertar.php" method="POST" class="insert-form">
            <h2>Agregar nuevo producto</h2>
            <label for="titulo"></label>
            <input type="text" name="titulo" id="titulo" placeholder="Titulo" required>

            <label for="precio"></label>
            <input type="number_format" name="precio" id="precio" placeholder="Precio" required>

            <label for="stock"></label>
            <input type="number_format" name="stock" id="stock" placeholder="Stock" required>

            <label for="imagen"></label>
            <input type="text" name="imagen" id="imagen" placeholder="URL de imagen">

            <button type="submit" class="btn-insert">Guardar</button>

        </form>
    </main>

    <a href="index.php"><button class="btn-insert" id="back-btn">Volver a la lista</button></a>
</body>

</html>