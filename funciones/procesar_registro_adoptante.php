<?php
require_once "sesion_check.php";
require_once "conexion.php";
require_once "validaciones.php";

$errores = [];

$nombre    = $_POST['nombre_completo'] ?? "";
$cedula    = $_POST['cedula'] ?? "";
$telefono  = $_POST['telefono'] ?? "";
$direccion = $_POST['direccion'] ?? "";
$email     = $_POST['email'] ?? "";

// -------------------- Validaciones --------------------
if (!validarTexto($nombre)) {
    $errores[] = "El nombre completo es obligatorio.";
}
if (!validarCedula($cedula)) {
    $errores[] = "La cédula debe tener el formato V-12345678 o E-12345678.";
}
if (!validarTelefono($telefono)) {
    $errores[] = "El teléfono ingresado no es válido.";
}
if (!validarEmail($email)) {
    $errores[] = "El correo electrónico no tiene un formato válido.";
}

if (count($errores) > 0) {
    $_SESSION['errores_adoptante'] = $errores;
    $_SESSION['datos_adoptante'] = $_POST;
    header("Location: ../paginas/registro_adoptante.php");
    exit();
}

// -------------------- Verificar cédula duplicada --------------------
$cedulaEsc = limpiar($conexion, $cedula);
$check = mysqli_query($conexion, "SELECT id_adoptante FROM adoptantes WHERE cedula = '$cedulaEsc'");
if (mysqli_num_rows($check) > 0) {
    $_SESSION['errores_adoptante'] = ["Ya existe un adoptante registrado con esa cédula."];
    $_SESSION['datos_adoptante'] = $_POST;
    header("Location: ../paginas/registro_adoptante.php");
    exit();
}

// -------------------- Insertar --------------------
$nombreEsc    = limpiar($conexion, $nombre);
$telefonoEsc  = limpiar($conexion, $telefono);
$direccionEsc = limpiar($conexion, $direccion);
$emailEsc     = limpiar($conexion, $email);

$sql = "INSERT INTO adoptantes (nombre_completo, cedula, telefono, direccion, email)
        VALUES ('$nombreEsc', '$cedulaEsc', '$telefonoEsc', '$direccionEsc', '$emailEsc')";

if (mysqli_query($conexion, $sql)) {
    $_SESSION['mensaje_exito'] = "El adoptante \"$nombre\" fue registrado exitosamente.";
} else {
    $_SESSION['mensaje_error'] = "Error de base de datos: " . mysqli_error($conexion);
}
header("Location: ../paginas/registro_adoptante.php");
exit();
?>
