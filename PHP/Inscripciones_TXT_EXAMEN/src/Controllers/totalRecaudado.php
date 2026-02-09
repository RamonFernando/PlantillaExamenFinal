<?php
function totalRecaudado(array $inscripciones, string $actividad): float {
    $total = 0;
    foreach ($inscripciones as $i) {
        if ($i["actividad"] === $actividad) {
            $total += $i["precio"];
        }
    }
    return $total;
}
