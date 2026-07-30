<?php
require_once "sesion_check.php";
require_once "conexion.php";
require_once "validaciones.php";

$errores = [];

$id_mascota   = $_POST['id_mascota'] ?? "";
$nuevo_estado = $_POST['estado'] ?? "";
$id_adoptante = $_POST['id_adoptante'] ?? "";
$observaciones = $_POST['observaciones'] ?? "";

$estadosValidos = ["Disponible", "En tratamiento", "Adoptada"];

if (!validarTexto($id_mascota) || !is_numeric($id_mascota)) {
    $errores[] = "Mascota inválida.";
}
if (!in_array($nuevo_estado, $estadosValidos)) {
    $errores[] = "El estado seleccionado no es válido.";
}
// Si se marca como Adoptada, es obligatorio indicar el adoptante
if ($nuevo_estado === "Adoptada" && (!validarTexto($id_adoptante) || !is_numeric($id_adoptante))) {
    $errores[] = "Debes seleccionar un adoptante para marcar la mascota como Adoptada.";
}

if (count($errores) > 0) {
    $_SESSION['errores_modificacion'] = $errores;
    header("Location: ../paginas/modificar_mascota.php?id=" . (int)$id_mascota);
    exit();
}

$id_mascota = (int)$id_mascota;
$estadoEsc  = limpiar($conexion, $nuevo_estado);

// -------------------- Actualizar el estado de la mascota --------------------
$sql = "UPDATE mascotas SET estado = '$estadoEsc' WHERE id_mascota = $id_mascota";

if (!mysqli_query($conexion, $sql)) {
    $_SESSION['errores_modificacion'] = ["Error de base de datos: " . mysqli_error($conexion)];
    header("Location: ../paginas/modificar_mascota.php?id=$id_mascota");
    exit();
}

// -------------------- Si fue marcada como Adoptada, registrar la adopción --------------------
if ($nuevo_estado === "Adoptada") {
    $id_adoptante = (int)$id_adoptante;
    $observacionesEsc = limpiar($conexion, $observaciones);
    $fechaHoy = date("Y-m-d");

    $sqlAdopcion = "INSERT INTO adopciones (id_mascota, id_adoptante, fecha_adopcion, observaciones)
                     VALUES ($id_mascota, $id_adoptante, '$fechaHoy', '$observacionesEsc')";
    mysqli_query($conexion, $sqlAdopcion);
}

$_SESSION['mensaje_exito'] = "El registro fue actualizado exitosamente.";
header("Location: ../paginas/consulta_mascotas.php");
exit();
?>
