<?php
require_once __DIR__ . '/../Helpers/validaciones.php';

function nuevaInscripcion($ruta, $nombre, $edad, $actividad, $precio): ?string {
    $error = validarInscripcion($nombre, $edad, $actividad, $precio);
    if ($error) return $error;

    $linea = $nombre . ";" . $edad . ";" . $actividad . ";" . $precio . PHP_EOL;
    file_put_contents($ruta, $linea, FILE_APPEND | LOCK_EX);
    return null;
}
