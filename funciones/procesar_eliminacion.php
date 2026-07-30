<?php
require_once "sesion_check.php";
require_once "conexion.php";

$id_mascota = $_GET['id'] ?? "";

if (!is_numeric($id_mascota)) {
    $_SESSION['mensaje_error'] = "Identificador de mascota inválido.";
    header("Location: ../paginas/consulta_mascotas.php");
    exit();
}

$id_mascota = (int)$id_mascota;

// Primero obtenemos el nombre y la ruta de imagen para poder borrarla del disco
$resultado = mysqli_query($conexion, "SELECT nombre, ruta_imagen FROM mascotas WHERE id_mascota = $id_mascota");
$mascota = mysqli_fetch_assoc($resultado);

if (!$mascota) {
    $_SESSION['mensaje_error'] = "La mascota que intentas eliminar no existe.";
    header("Location: ../paginas/consulta_mascotas.php");
    exit();
}

// Eliminamos el registro (las adopciones asociadas se borran en cascada, ver FK)
$sql = "DELETE FROM mascotas WHERE id_mascota = $id_mascota";

if (mysqli_query($conexion, $sql)) {
    // Borramos también el archivo de imagen del servidor, si existe
    $rutaImagen = "../" . $mascota['ruta_imagen'];
    if (file_exists($rutaImagen)) {
        unlink($rutaImagen);
    }
    $_SESSION['mensaje_exito'] = "La mascota \"" . $mascota['nombre'] . "\" fue eliminada correctamente.";
} else {
    $_SESSION['mensaje_error'] = "Error de base de datos: " . mysqli_error($conexion);
}

header("Location: ../paginas/consulta_mascotas.php");
exit();
?>
