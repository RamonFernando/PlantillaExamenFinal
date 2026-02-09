<?php
function cargarInscripciones(string $ruta): array {
    if (!file_exists($ruta)) return [];
    $lineas = file($ruta, FILE_IGNORE_NEW_LINES);
    $inscripciones = [];

    foreach ($lineas as $linea) {
        [$nombre, $edad, $actividad, $precio] = explode(";", $linea);
        $inscripciones[] = [
            "nombre" => $nombre,
            "edad" => (int)$edad,
            "actividad" => $actividad,
            "precio" => (float)$precio
        ];
    }
    return $inscripciones;
}
