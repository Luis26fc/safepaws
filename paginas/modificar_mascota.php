<?php
require_once "../funciones/sesion_check.php";
require_once "../funciones/conexion.php";

$errores = $_SESSION['errores_modificacion'] ?? [];
unset($_SESSION['errores_modificacion']);

$id = $_GET['id'] ?? "";
if (!is_numeric($id)) {
    header("Location: consulta_mascotas.php");
    exit();
}
$id = (int)$id;

$resultado = mysqli_query($conexion, "SELECT * FROM mascotas WHERE id_mascota = $id");
$mascota = mysqli_fetch_assoc($resultado);

if (!$mascota) {
    $_SESSION['mensaje_error'] = "La mascota solicitada no existe.";
    header("Location: consulta_mascotas.php");
    exit();
}

// Lista de adoptantes para el select (usado cuando el nuevo estado es "Adoptada")
$adoptantes = mysqli_query($conexion, "SELECT id_adoptante, nombre_completo, cedula FROM adoptantes ORDER BY nombre_completo");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SafePaws - Modificar Mascota</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <script>
        // Muestra el bloque de selección de adoptante solo si el estado es "Adoptada"
        function alCambiarEstado() {
            var estado = document.getElementById('estado').value;
            document.getElementById('bloque-adoptante').style.display =
                (estado === 'Adoptada') ? 'table-row' : 'none';
        }
        window.onload = alCambiarEstado;
    </script>
</head>
<body>
    <div align="center">
        <?php require "../funciones/navbar.php"; ?>

        <h1>Modificar Mascota: <?php echo htmlspecialchars($mascota['nombre']); ?></h1>

        <?php if (count($errores) > 0): ?>
            <div class="alerta alerta-error">
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="../funciones/procesar_modificacion.php" method="POST">
            <input type="hidden" name="id_mascota" value="<?php echo $mascota['id_mascota']; ?>">
            <table border="1" cellpadding="10" cellspacing="0">
                <tr>
                    <td colspan="2" bgcolor="#f2f2f2"><b>Datos Actuales</b></td>
                </tr>
                <tr>
                    <td><b>Especie:</b></td>
                    <td><?php echo htmlspecialchars($mascota['especie']); ?></td>
                </tr>
                <tr>
                    <td><b>Raza:</b></td>
                    <td><?php echo htmlspecialchars($mascota['raza']); ?></td>
                </tr>
                <tr>
                    <td><label for="estado">Nuevo Estado:</label></td>
                    <td>
                        <select id="estado" name="estado" onchange="alCambiarEstado()">
                            <option value="Disponible" <?php echo $mascota['estado'] === 'Disponible' ? 'selected' : ''; ?>>Disponible</option>
                            <option value="En tratamiento" <?php echo $mascota['estado'] === 'En tratamiento' ? 'selected' : ''; ?>>En tratamiento</option>
                            <option value="Adoptada" <?php echo $mascota['estado'] === 'Adoptada' ? 'selected' : ''; ?>>Adoptada</option>
                        </select>
                    </td>
                </tr>
                <tr id="bloque-adoptante">
                    <td><label for="id_adoptante">Adoptante:</label></td>
                    <td>
                        <select id="id_adoptante" name="id_adoptante">
                            <option value="">-- Selecciona un adoptante --</option>
                            <?php while ($a = mysqli_fetch_assoc($adoptantes)): ?>
                                <option value="<?php echo $a['id_adoptante']; ?>">
                                    <?php echo htmlspecialchars($a['nombre_completo'] . " (" . $a['cedula'] . ")"); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <?php if (mysqli_num_rows($adoptantes) === 0): ?>
                            <br><small>No hay adoptantes registrados. <a href="registro_adoptante.php">Registrar uno.</a></small>
                        <?php endif; ?>
                        <br>
                        <input type="text" name="observaciones" placeholder="Observaciones (opcional)" style="width: 90%; margin-top:8px;">
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <a class="enlace-simple" href="consulta_mascotas.php">Cancelar</a> &nbsp;
                        <input type="submit" value="Guardar Cambios">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
