<?php
require_once "../funciones/sesion_check.php";
require_once "../funciones/conexion.php";
require_once "../funciones/validaciones.php";

$hoy = date("Y-m-d");
$primerDiaMes = date("Y-m-01");

$fechaInicio = $_GET['fecha_inicio'] ?? $primerDiaMes;
$fechaFin    = $_GET['fecha_fin'] ?? $hoy;
$error = null;
$resultado = null;
$totalAdopciones = 0;

if (isset($_GET['buscar'])) {
    if (!validarFecha($fechaInicio) || !validarFecha($fechaFin)) {
        $error = "Debes indicar un rango de fechas válido.";
    } elseif ($fechaInicio > $fechaFin) {
        $error = "La fecha de inicio no puede ser posterior a la fecha final.";
    }
}

if (!$error) {
    $inicioEsc = mysqli_real_escape_string($conexion, $fechaInicio);
    $finEsc    = mysqli_real_escape_string($conexion, $fechaFin);

    $sql = "SELECT ad.id_adopcion, ad.fecha_adopcion, ad.observaciones,
                   m.nombre AS nombre_mascota, m.especie,
                   ap.nombre_completo AS nombre_adoptante, ap.cedula, ap.telefono
            FROM adopciones ad
            INNER JOIN mascotas m ON ad.id_mascota = m.id_mascota
            INNER JOIN adoptantes ap ON ad.id_adoptante = ap.id_adoptante
            WHERE ad.fecha_adopcion BETWEEN '$inicioEsc' AND '$finEsc'
            ORDER BY ad.fecha_adopcion DESC";

    $resultado = mysqli_query($conexion, $sql);
    $totalAdopciones = $resultado ? mysqli_num_rows($resultado) : 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SafePaws - Reporte de Adopciones</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <div align="center">
        <?php require "../funciones/navbar.php"; ?>

        <h1>Reporte de Adopciones Concretadas</h1>

        <?php if ($error): ?>
            <div class="alerta alerta-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form class="filtro-form" method="GET" action="reporte_adopciones.php">
            <div>
                <label for="fecha_inicio">Desde</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio" value="<?php echo htmlspecialchars($fechaInicio); ?>">
            </div>
            <div>
                <label for="fecha_fin">Hasta</label>
                <input type="date" id="fecha_fin" name="fecha_fin" value="<?php echo htmlspecialchars($fechaFin); ?>">
            </div>
            <div>
                <input type="submit" name="buscar" value="Generar Reporte">
            </div>
        </form>

        <?php if ($resultado): ?>
            <p><b><?php echo $totalAdopciones; ?></b> adopción(es) concretada(s) entre <?php echo htmlspecialchars($fechaInicio); ?> y <?php echo htmlspecialchars($fechaFin); ?>.</p>

            <table class="tabla-listado" border="1" cellpadding="8" cellspacing="0">
                <tr>
                    <th>Fecha</th>
                    <th>Mascota</th>
                    <th>Especie</th>
                    <th>Adoptante</th>
                    <th>Cédula</th>
                    <th>Teléfono</th>
                    <th>Observaciones</th>
                </tr>
                <?php if ($totalAdopciones === 0): ?>
                    <tr><td colspan="7">No hay adopciones registradas en ese rango de fechas.</td></tr>
                <?php else: ?>
                    <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($fila['fecha_adopcion']); ?></td>
                            <td><?php echo htmlspecialchars($fila['nombre_mascota']); ?></td>
                            <td><?php echo htmlspecialchars($fila['especie']); ?></td>
                            <td><?php echo htmlspecialchars($fila['nombre_adoptante']); ?></td>
                            <td><?php echo htmlspecialchars($fila['cedula']); ?></td>
                            <td><?php echo htmlspecialchars($fila['telefono']); ?></td>
                            <td><?php echo htmlspecialchars($fila['observaciones']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
