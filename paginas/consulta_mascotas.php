<?php
require_once "../funciones/sesion_check.php";
require_once "../funciones/conexion.php";

$exito = $_SESSION['mensaje_exito'] ?? null;
$errorMsg = $_SESSION['mensaje_error'] ?? null;
unset($_SESSION['mensaje_exito'], $_SESSION['mensaje_error']);

// -------------------- Filtros --------------------
$especieFiltro = $_GET['especie'] ?? "Todas";
$nombreFiltro  = trim($_GET['nombre'] ?? "");

$condiciones = [];
if ($especieFiltro !== "Todas" && $especieFiltro !== "") {
    $especieEsc = mysqli_real_escape_string($conexion, $especieFiltro);
    $condiciones[] = "especie = '$especieEsc'";
}
if ($nombreFiltro !== "") {
    $nombreEsc = mysqli_real_escape_string($conexion, $nombreFiltro);
    $condiciones[] = "nombre LIKE '%$nombreEsc%'";
}

$sql = "SELECT id_mascota, nombre, especie, raza, edad, estado, ruta_imagen FROM mascotas";
if (count($condiciones) > 0) {
    $sql .= " WHERE " . implode(" AND ", $condiciones);
}
$sql .= " ORDER BY id_mascota DESC";

$resultado = mysqli_query($conexion, $sql);

function claseBadge($estado) {
    switch ($estado) {
        case 'Disponible': return 'badge-disponible';
        case 'En tratamiento': return 'badge-tratamiento';
        case 'Adoptada': return 'badge-adoptada';
        default: return '';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SafePaws - Consulta de Mascotas</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <div align="center">
        <?php require "../funciones/navbar.php"; ?>

        <h1>Catálogo de Mascotas</h1>

        <?php if ($exito): ?>
            <div class="alerta alerta-exito"><?php echo htmlspecialchars($exito); ?></div>
        <?php endif; ?>
        <?php if ($errorMsg): ?>
            <div class="alerta alerta-error"><?php echo htmlspecialchars($errorMsg); ?></div>
        <?php endif; ?>

        <form class="filtro-form" method="GET" action="consulta_mascotas.php">
            <div>
                <label for="especie">Filtrar por especie</label>
                <select id="especie" name="especie">
                    <option value="Todas" <?php echo $especieFiltro === 'Todas' ? 'selected' : ''; ?>>Todas</option>
                    <option value="Perro" <?php echo $especieFiltro === 'Perro' ? 'selected' : ''; ?>>Perro</option>
                    <option value="Gato" <?php echo $especieFiltro === 'Gato' ? 'selected' : ''; ?>>Gato</option>
                    <option value="Otro" <?php echo $especieFiltro === 'Otro' ? 'selected' : ''; ?>>Otro</option>
                </select>
            </div>
            <div>
                <label for="nombre">Buscar por nombre</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombreFiltro); ?>" placeholder="Ej: Firulais">
            </div>
            <div>
                <input type="submit" value="Buscar">
            </div>
        </form>

        <table class="tabla-listado" border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Especie</th>
                <th>Raza</th>
                <th>Edad</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            <?php if (mysqli_num_rows($resultado) === 0): ?>
                <tr><td colspan="7">No se encontraron mascotas con ese criterio.</td></tr>
            <?php else: ?>
                <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td><img class="miniatura" src="../<?php echo htmlspecialchars($fila['ruta_imagen']); ?>" alt="<?php echo htmlspecialchars($fila['nombre']); ?>"></td>
                        <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($fila['especie']); ?></td>
                        <td><?php echo htmlspecialchars($fila['raza']); ?></td>
                        <td><?php echo $fila['edad'] !== null ? htmlspecialchars($fila['edad']) : '-'; ?></td>
                        <td><span class="badge <?php echo claseBadge($fila['estado']); ?>"><?php echo htmlspecialchars($fila['estado']); ?></span></td>
                        <td class="acciones">
                            <a class="accion-editar" href="modificar_mascota.php?id=<?php echo $fila['id_mascota']; ?>">Modificar</a>
                            <a class="accion-eliminar" href="../funciones/procesar_eliminacion.php?id=<?php echo $fila['id_mascota']; ?>" onclick="return confirm('¿Seguro que deseas eliminar a <?php echo htmlspecialchars($fila['nombre']); ?>?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
