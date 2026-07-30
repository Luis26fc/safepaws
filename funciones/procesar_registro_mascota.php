<?php
require_once "sesion_check.php";
require_once "conexion.php";
require_once "validaciones.php";

$errores = [];

// -------------------- Recolectar datos --------------------
$nombre  = $_POST['nombre'] ?? "";
$especie = $_POST['especie'] ?? "";
$raza    = $_POST['raza'] ?? "";
$edad    = $_POST['edad'] ?? "";

// -------------------- Validaciones --------------------
if (!validarTexto($nombre)) {
    $errores[] = "El nombre de la mascota es obligatorio.";
}
if (!validarTexto($especie)) {
    $errores[] = "Debes seleccionar una especie.";
}
if ($edad !== "" && !validarEdad($edad)) {
    $errores[] = "La edad debe ser un número entre 0 y 40.";
}

$errorImagen = validarImagen($_FILES['foto'] ?? []);
if ($errorImagen !== null) {
    $errores[] = $errorImagen;
}

// -------------------- Si hay errores, volvemos al formulario --------------------
if (count($errores) > 0) {
    $_SESSION['errores_mascota'] = $errores;
    $_SESSION['datos_mascota'] = $_POST;
    header("Location: ../paginas/registro_mascotas.php");
    exit();
}

// -------------------- Subir la imagen --------------------
$directorioDestino = "../imagenes/mascotas/";
if (!is_dir($directorioDestino)) {
    mkdir($directorioDestino, 0755, true);
}

$extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
$nombreArchivo = "mascota_" . time() . "_" . rand(1000, 9999) . "." . $extension;
$rutaCompleta = $directorioDestino . $nombreArchivo;
$rutaGuardarBD = "imagenes/mascotas/" . $nombreArchivo;

if (!move_uploaded_file($_FILES['foto']['tmp_name'], $rutaCompleta)) {
    $_SESSION['errores_mascota'] = ["Ocurrió un error al subir la imagen. Intenta nuevamente."];
    $_SESSION['datos_mascota'] = $_POST;
    header("Location: ../paginas/registro_mascotas.php");
    exit();
}

// -------------------- Insertar en la base de datos --------------------
$nombreEsc  = limpiar($conexion, $nombre);
$especieEsc = limpiar($conexion, $especie);
$razaEsc    = limpiar($conexion, $raza);
$edadValor  = ($edad === "") ? "NULL" : (int)$edad;

$sql = "INSERT INTO mascotas (nombre, especie, raza, edad, estado, ruta_imagen)
        VALUES ('$nombreEsc', '$especieEsc', '$razaEsc', $edadValor, 'Disponible', '$rutaGuardarBD')";

if (mysqli_query($conexion, $sql)) {
    $_SESSION['mensaje_exito'] = "La mascota \"$nombre\" fue registrada exitosamente.";
    header("Location: ../paginas/consulta_mascotas.php");
    exit();
} else {
    $_SESSION['errores_mascota'] = ["Error de base de datos: " . mysqli_error($conexion)];
    $_SESSION['datos_mascota'] = $_POST;
    header("Location: ../paginas/registro_mascotas.php");
    exit();
}
?>
