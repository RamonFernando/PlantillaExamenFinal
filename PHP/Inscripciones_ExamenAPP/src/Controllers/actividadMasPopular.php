<?php
    function actividadMasPopular($filename) {
        $inscripciones = cargarInscripciones($filename);
        $actividadCont = array();

        foreach ($inscripciones as $inscripcion) {
            $actividad = $inscripcion->getActividad();
            if (!isset($actividadCont[$actividad])) {
                $actividadCont[$actividad] = 0;
            }
            $actividadCont[$actividad]++;
        }

        $maxCont = 0;
        $actividadMasPopular = null;

        foreach ($actividadCont as $actividad => $cont) {
            if ($cont > $maxCont) {
                $maxCont = $cont;
                $actividadMasPopular = $actividad;
            }
        }

        return "La actividad mas popular es " . $actividadMasPopular . " con " . $maxCont . " inscripciones.";
    }
?>