<?php
require_once "../funciones/sesion_check.php";

$errores = $_SESSION['errores_adoptante'] ?? [];
$datos   = $_SESSION['datos_adoptante'] ?? [];
$exito   = $_SESSION['mensaje_exito'] ?? null;
$errorBD = $_SESSION['mensaje_error'] ?? null;
unset($_SESSION['errores_adoptante'], $_SESSION['datos_adoptante'], $_SESSION['mensaje_exito'], $_SESSION['mensaje_error']);

function valor($datos, $campo) {
    return isset($datos[$campo]) ? htmlspecialchars($datos[$campo]) : "";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SafePaws - Registro de Adoptante</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <div align="center">
        <?php require "../funciones/navbar.php"; ?>

        <h1>Registro de Solicitante / Adoptante</h1>

        <?php if ($exito): ?>
            <div class="alerta alerta-exito"><?php echo htmlspecialchars($exito); ?></div>
        <?php endif; ?>
        <?php if ($errorBD): ?>
            <div class="alerta alerta-error"><?php echo htmlspecialchars($errorBD); ?></div>
        <?php endif; ?>
        <?php if (count($errores) > 0): ?>
            <div class="alerta alerta-error">
                <b>Corrige los siguientes errores:</b>
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="../funciones/procesar_registro_adoptante.php" method="POST">
            <table border="1" cellpadding="10" cellspacing="0">
                <tr>
                    <td colspan="2" bgcolor="#f2f2f2"><b>Datos del Adoptante</b></td>
                </tr>
                <tr>
                    <td><label for="nombre_completo">Nombre Completo:</label></td>
                    <td><input type="text" id="nombre_completo" name="nombre_completo" value="<?php echo valor($datos, 'nombre_completo'); ?>" required></td>
                </tr>
                <tr>
                    <td><label for="cedula">Cédula (V-12345678):</label></td>
                    <td><input type="text" id="cedula" name="cedula" placeholder="V-12345678" value="<?php echo valor($datos, 'cedula'); ?>" required></td>
                </tr>
                <tr>
                    <td><label for="telefono">Teléfono:</label></td>
                    <td><input type="text" id="telefono" name="telefono" placeholder="0414-1234567" value="<?php echo valor($datos, 'telefono'); ?>" required></td>
                </tr>
                <tr>
                    <td><label for="direccion">Dirección:</label></td>
                    <td><input type="text" id="direccion" name="direccion" value="<?php echo valor($datos, 'direccion'); ?>"></td>
                </tr>
                <tr>
                    <td><label for="email">Correo Electrónico:</label></td>
                    <td><input type="email" id="email" name="email" value="<?php echo valor($datos, 'email'); ?>"></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="reset" value="Limpiar Campos">
                        <input type="submit" value="Registrar Adoptante">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
