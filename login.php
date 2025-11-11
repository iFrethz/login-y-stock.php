<!-- login.php -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="/web/php_bd/styles.css">

</head>

<body class="center-body">
    <center>
        <h1>Inicio de sesión</h1>
    </center>
    <main class="form-content">

        <!-- Formulario para que el usuario ingrese -->
        <form action="login.php" method="POST" class="login-form">
            <label for="email"></label>
            <input type="email" name="email" id="email" required placeholder="Correo">

            <label for="password"></label>
            <input type="password" name="password" id="password" required placeholder="Constraseña">

            <button class="btn-login" type="submit">Ingresar</button>
        </form>
    </main>
    <?php
    // Incluimos la conexión
    include("conexion.php");

    // Verificamos si el formulario fue enviado
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // Capturamos los datos del formulario
        $correo = $_POST["email"];
        $contrasena = $_POST["password"];

        // Buscamos el usuario en la base de datos por su correo
        $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();

        // Guardamos el resultado
        $resultado = $stmt->get_result();

        // Verificamos si existe el usuario
        if ($resultado->num_rows > 0) {

            // Obtenemos los datos del usuario
            $usuario = $resultado->fetch_assoc();

            // Verificamos que la contraseña ingresada coincida con la almacenada (encriptada)
            if ($contrasena === $usuario["contrasena"]) {

                // Iniciamos la sesión
                session_start();
                $_SESSION["usuario"] = $usuario["nombre"];

                echo "<h2> Bienvenido, " . htmlspecialchars($usuario["nombre"]) . ".</h2>";
    ?>
                <script>
                    alert(" ✅Usted a ingresado exitosamente!")
                </script>
    <?php
                echo "<a href='index.php'><button>Ir al panel</button></a>";
            } else {
                echo "<p>❌ Contraseña incorrecta.</p>";
            }
        } else {
            echo "<p>❌ Usuario no encontrado.</p>";
        }

        // Cerramos todo
        $stmt->close();
        $conexion->close();
    }
    ?>

</body>

</html>