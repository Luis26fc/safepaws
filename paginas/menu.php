<?php require_once "../funciones/sesion_check.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SafePaws - Menú Principal</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <div align="center">
        <?php require "../funciones/navbar.php"; ?>

        <h1>Panel de Administración</h1>
        <p>Bienvenido/a, <b><?php echo htmlspecialchars($_SESSION['nombre_admin']); ?></b>. Elige un módulo para comenzar.</p>

        <div class="contenedor-tarjetas">
            <a class="tarjeta-modulo" href="registro_mascotas.php">
                <div class="icono">➕</div>
                <h3>Inclusión</h3>
                <p>Registrar una nueva mascota rescatada</p>
            </a>

            <a class="tarjeta-modulo" href="registro_adoptante.php">
                <div class="icono">🧍</div>
                <h3>Inclusión</h3>
                <p>Registrar un nuevo solicitante / adoptante</p>
            </a>

            <a class="tarjeta-modulo" href="consulta_mascotas.php">
                <div class="icono">🔍</div>
                <h3>Consulta</h3>
                <p>Buscar y filtrar el catálogo de mascotas</p>
            </a>

            <a class="tarjeta-modulo" href="consulta_mascotas.php">
                <div class="icono">✏️</div>
                <h3>Modificación</h3>
                <p>Actualizar el estado de una mascota</p>
            </a>

            <a class="tarjeta-modulo" href="consulta_mascotas.php">
                <div class="icono">🗑️</div>
                <h3>Eliminación</h3>
                <p>Eliminar registros de mascotas</p>
            </a>

            <a class="tarjeta-modulo" href="reporte_adopciones.php">
                <div class="icono">📊</div>
                <h3>Reporte</h3>
                <p>Adopciones concretadas por rango de fechas</p>
            </a>
        </div>
    </div>
</body>
</html>
