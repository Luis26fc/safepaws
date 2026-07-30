<?php
// =========================================================
// Control de acceso por sesión
// Se incluye al INICIO de cada página que solo debe ver
// un administrador con sesión iniciada.
// =========================================================
session_start();

if (!isset($_SESSION['id_admin'])) {
    // No hay sesión activa -> lo mandamos de vuelta al login
    header("Location: index.php?error=sesion");
    exit();
}
?>
