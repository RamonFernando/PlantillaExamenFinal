<?php
function actividadMasPopular(array $inscripciones): array {

    $contador = [];

    foreach ($inscripciones as $i) {

        // Validación básica
        if (!isset($i["actividad"]) || trim($i["actividad"]) === "") {
            continue;
        }

        $actividad = $i["actividad"];

        $contador[$actividad] = ($contador[$actividad] ?? 0) + 1;
    }

    if (empty($contador)) {
        return ["ninguna", 0];
    }

    arsort($contador);

    $actividadMasPopular = array_key_first($contador);
    $cantidad = $contador[$actividadMasPopular];

    return [$actividadMasPopular, $cantidad];
}

