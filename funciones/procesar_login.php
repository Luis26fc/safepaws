<?php
session_start();
require_once "conexion.php";

$usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : "";
$clave   = isset($_POST['clave']) ? trim($_POST['clave']) : "";

// Validación básica de campos requeridos
if ($usuario === "" || $clave === "") {
    header("Location: ../paginas/index.php?error=vacio");
    exit();
}

$usuarioEscapado = mysqli_real_escape_string($conexion, $usuario);
$sql = "SELECT id_admin, usuario, clave, nombre_completo
        FROM administradores
        WHERE usuario = '$usuarioEscapado'
        LIMIT 1";
$resultado = mysqli_query($conexion, $sql);

if ($resultado && mysqli_num_rows($resultado) === 1) {
    $fila = mysqli_fetch_assoc($resultado);

    // password_verify compara la clave en texto plano contra el hash guardado
    if (password_verify($clave, $fila['clave'])) {
        $_SESSION['id_admin'] = $fila['id_admin'];
        $_SESSION['nombre_admin'] = $fila['nombre_completo'];
        header("Location: ../paginas/menu.php");
        exit();
    }
}

// Si llegamos aquí, usuario o clave incorrectos
header("Location: ../paginas/index.php?error=credenciales");
exit();
?>
