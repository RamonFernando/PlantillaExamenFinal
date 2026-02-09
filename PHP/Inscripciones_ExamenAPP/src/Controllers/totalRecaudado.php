<?php
    function totalRecaudado($filename) {
        $inscripciones = cargarInscripciones($filename);
        $total = 0.0;

        foreach ($inscripciones as $inscripcion) {
            if ($inscripcion->getActividad() === $filename) {
                $total += $inscripcion->getPrecioPagado();
            }
        }
        return $total;
    }
?>