<?php
// ----------------------------------------------------
// ARCHIVO: logout.php
// ----------------------------------------------------
// Este archivo destruye la sesión del usuario y lo
// redirige nuevamente al login.
// ----------------------------------------------------

session_start();
session_destroy(); // Borra todas las variables de sesión
header("Location: login.php"); // Redirige al inicio
exit;
?>
