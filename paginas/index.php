<?php
session_start();
// Si ya hay sesión activa, mandamos directo al menú
if (isset($_SESSION['id_admin'])) {
    header("Location: menu.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SafePaws - Iniciar Sesión</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <div align="center">
        <h1>🐾 SafePaws</h1>
        <p>Sistema de Adopción y Refugio de Mascotas</p>

        <?php if (isset($_GET['error'])): ?>
            <div class="alerta alerta-error">
                <?php
                if ($_GET['error'] === 'credenciales') {
                    echo "Usuario o clave incorrectos.";
                } elseif ($_GET['error'] === 'vacio') {
                    echo "Debes completar usuario y clave.";
                } elseif ($_GET['error'] === 'sesion') {
                    echo "Debes iniciar sesión para continuar.";
                }
                ?>
            </div>
        <?php endif; ?>

        <form action="../funciones/procesar_login.php" method="POST">
            <table border="1" cellpadding="10" cellspacing="0">
                <tr>
                    <td colspan="2" bgcolor="#f2f2f2"><b>Acceso Administrador</b></td>
                </tr>
                <tr>
                    <td><label for="usuario">Usuario:</label></td>
                    <td><input type="text" id="usuario" name="usuario" required></td>
                </tr>
                <tr>
                    <td><label for="clave">Clave:</label></td>
                    <td><input type="password" id="clave" name="clave" required></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" value="Ingresar">
                    </td>
                </tr>
            </table>
        </form>
        <p style="font-size:12px; color:#777;">Usuario de prueba: <b>admin</b> / Clave: <b>admin123</b></p>
    </div>
</body>
</html>
