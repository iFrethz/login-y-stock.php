<?php
// Iniciamos sesión
session_start();

// Si el usuario no ha iniciado sesión, lo redirigimos al login
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

// Incluimos la conexión
include("conexion.php");

// Consultamos los productos desde la BD
$sql = "SELECT id, titulo, precio, stock, imagen FROM productos";
$resultado = $conexion->query($sql);
$productos = [];
while ($fila = $resultado->fetch_assoc()) {
    $productos[] = $fila;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de productos</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <h2>Lista de productos</h2>
    <p>Bienvenido, <?= htmlspecialchars($_SESSION["usuario"]); ?></p>
    <?php if (isset($_GET["mensaje"])) { ?>
        <p style="color: green; font-weight: bold;"><?= htmlspecialchars($_GET["mensaje"]); ?></p>
    <?php } elseif (isset($_GET["error"])) { ?>
        <p style="color: red; font-weight: bold;"><?= htmlspecialchars($_GET["error"]); ?></p>
    <?php } ?>

    <a href="insertar.php"><button>Agregar nuevo producto</button></a>
    <a href="logout.php"><button>Cerrar sesión</button></a>

    <hr>

    <ul>
        <?php 
        // Mostramos la lista de productos desde el array $productos
        foreach ($productos as $fila) { ?>
            <li>
                <h4>
                    ID: <?= $fila['id'] ?><br>
                    Nombre: 
                    <?= htmlspecialchars($fila['titulo']) ?><br>
                    Precio: <?= $fila['precio'] ?><br>
                    Stock: <?= $fila['stock'] ?><br>

                    <?php if ($fila['imagen']) { ?>
                        <img src="<?= $fila['imagen'] ?>" width="200" height="100"><br>
                    <?php } else { ?>
                        Imagen no disponible<br>
                    <?php } ?>
                </h4>
            </li>
        <?php } ?>
    </ul>

    <hr>

    <h2>Registrar Movimiento de Stock</h2>

    <section class="form-container">
        <h3>Registrar Entrada (Compra)</h3>
        <form action="registrar_entrada.php" method="POST">
            <label for="producto_entrada">Producto:</label>
            <select name="producto_id" id="producto_entrada" required>
                <option value="">-- Seleccionar producto --</option>
                <?php foreach ($productos as $producto) { ?>
                    <option value="<?= $producto['id'] ?>"><?= htmlspecialchars($producto['titulo']) ?></option>
                <?php } ?>
            </select>

            <label for="cantidad_entrada">Cantidad:</label>
            <input type="number" name="cantidad" id="cantidad_entrada" min="1" required>

            <button type="submit">Guardar Entrada</button>
        </form>
    </section>

    <section class="form-container">
        <h3>Registrar Salida (Entrega)</h3>
        <form action="registrar_salida.php" method="POST">
            <label for="producto_salida">Producto:</label>
            <select name="producto_id" id="producto_salida" required>
                <option value="">-- Seleccionar producto --</option>
                <?php foreach ($productos as $producto) { ?>
                    <option value="<?= $producto['id'] ?>"><?= htmlspecialchars($producto['titulo']) ?></option>
                <?php } ?>
            </select>

            <label for="cantidad_salida">Cantidad:</label>
            <input type="number" name="cantidad" id="cantidad_salida" min="1" required>

            <button type="submit">Registrar Salida</button>
        </form>
    </section>
</body>
</html>

<?php
$resultado->close();
$conexion->close();
?>
