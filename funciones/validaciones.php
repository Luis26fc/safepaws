<?php
// =========================================================
// Funciones de validación reutilizables
// Se usan en procesar_registro_mascota.php,
// procesar_registro_adoptante.php y procesar_modificacion.php
// =========================================================

// Verifica que un campo de texto no esté vacío y le quita espacios
function validarTexto($valor) {
    return trim($valor) !== "";
}

// Verifica que un valor sea numérico y esté dentro de un rango razonable
function validarEdad($valor) {
    return is_numeric($valor) && $valor >= 0 && $valor <= 40;
}

// Verifica formato básico de cédula venezolana: V-12345678 / E-12345678
function validarCedula($valor) {
    return preg_match('/^[VE]-\d{6,9}$/i', trim($valor));
}

// Verifica formato básico de teléfono (solo números, guiones y espacios)
function validarTelefono($valor) {
    return preg_match('/^[0-9\-\s]{7,20}$/', trim($valor));
}

// Verifica formato de correo electrónico
function validarEmail($valor) {
    if (trim($valor) === "") return true; // email es opcional
    return filter_var($valor, FILTER_VALIDATE_EMAIL) !== false;
}

// Verifica que la fecha tenga formato YYYY-MM-DD válido
function validarFecha($valor) {
    $partes = explode('-', $valor);
    if (count($partes) !== 3) return false;
    return checkdate((int)$partes[1], (int)$partes[2], (int)$partes[0]);
}

// Valida la imagen subida: tipo y tamaño
function validarImagen($archivo) {
    $tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!isset($archivo['tmp_name']) || $archivo['error'] !== UPLOAD_ERR_OK) {
        return "Debes seleccionar una imagen válida.";
    }
    if (!in_array(mime_content_type($archivo['tmp_name']), $tiposPermitidos)) {
        return "El archivo debe ser una imagen (jpg, png, gif o webp).";
    }
    if ($archivo['size'] > 5 * 1024 * 1024) {
        return "La imagen no debe superar los 5MB.";
    }
    return null; // sin errores
}

// Limpia una cadena para prevenir XSS al mostrarla en HTML
function limpiar($conexion, $valor) {
    return mysqli_real_escape_string($conexion, trim($valor));
}
?>
