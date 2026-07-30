<?php
// =========================================================
// Datos de configuración del servidor
// =========================================================
// EN LOCAL (XAMPP):
// $servidor = "localhost"; $usuario_db = "root"; $clave_db = ""; $base_datos = "safepaws";

// EN HOSTING GRATUITO (InfinityFree u otro): reemplaza con los datos
// exactos que te dio el panel de MySQL Databases (NO uses localhost).
$servidor   = "sqlXXX.infinityfree.com";     // host de la BD que te asignaron
$usuario_db = "epiz_XXXXXXXX_safepaws";      // usuario que te asignaron
$clave_db   = "TU_CLAVE_AQUI";               // clave que TÚ pusiste al crear la BD
$base_datos = "epiz_XXXXXXXX_safepaws";      // nombre completo de la base de datos

// 1. Intentamos conectar al servidor MySQL con mysqli
//    (mysql_connect ya NO existe en PHP 7+, por eso usamos mysqli)
$conexion = mysqli_connect($servidor, $usuario_db, $clave_db, $base_datos);

// 2. Verificamos si hubo error de conexión
if (!$conexion) {
    die("Error conectando a la base de datos: " . mysqli_connect_error());
}

// 3. Forzamos UTF-8 para evitar problemas con tildes/ñ
mysqli_set_charset($conexion, "utf8");

// Si quieres probar que funciona, puedes descomentar la siguiente línea:
// echo "¡Conexión exitosa a SafePaws!";
?>
