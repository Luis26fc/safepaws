<?php
require_once "../funciones/sesion_check.php";

$errores = $_SESSION['errores_mascota'] ?? [];
$datos   = $_SESSION['datos_mascota'] ?? [];
unset($_SESSION['errores_mascota'], $_SESSION['datos_mascota']);

// Función corta para "recordar" lo que el usuario escribió si hubo error
function valor($datos, $campo) {
    return isset($datos[$campo]) ? htmlspecialchars($datos[$campo]) : "";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SafePaws - Registro de Mascotas</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <div align="center">
        <?php require "../funciones/navbar.php"; ?>

        <h1>Ingreso de Nueva Mascota a SafePaws</h1>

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

        <!-- El atributo enctype es OBLIGATORIO para poder subir imágenes -->
        <form action="../funciones/procesar_registro_mascota.php" method="POST" enctype="multipart/form-data">
            <table border="1" cellpadding="10" cellspacing="0">
                <tr>
                    <td colspan="2" bgcolor="#f2f2f2"><b>Datos de la Mascota</b></td>
                </tr>
                <tr>
                    <td><label for="nombre">Nombre:</label></td>
                    <td><input type="text" id="nombre" name="nombre" value="<?php echo valor($datos, 'nombre'); ?>" required></td>
                </tr>
                <tr>
                    <td><label for="especie">Especie:</label></td>
                    <td>
                        <select id="especie" name="especie">
                            <option value="Perro" <?php echo (valor($datos,'especie') === 'Perro') ? 'selected' : ''; ?>>Perro</option>
                            <option value="Gato" <?php echo (valor($datos,'especie') === 'Gato') ? 'selected' : ''; ?>>Gato</option>
                            <option value="Otro" <?php echo (valor($datos,'especie') === 'Otro') ? 'selected' : ''; ?>>Otro</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="raza">Raza:</label></td>
                    <td><input type="text" id="raza" name="raza" value="<?php echo valor($datos, 'raza'); ?>"></td>
                </tr>
                <tr>
                    <td><label for="edad">Edad (Años):</label></td>
                    <td><input type="number" id="edad" name="edad" min="0" max="40" value="<?php echo valor($datos, 'edad'); ?>"></td>
                </tr>
                <!-- Campo para subir la imagen de la mascota -->
                <tr>
                    <td><label for="foto">Fotografía de la Mascota:</label></td>
                    <td><input type="file" id="foto" name="foto" accept="image/*" required></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="reset" value="Limpiar Campos">
                        <input type="submit" value="Registrar Mascota">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
