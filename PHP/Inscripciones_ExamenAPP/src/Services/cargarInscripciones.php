<?php
    function cargarInscripciones($filename) {
        $inscripciones = array();

        if (!file_exists($filename)) {
            return $inscripciones; // Retorna un array vacío si el archivo no existe
        }

        $file = fopen($filename, "r");
        if ($file) {
            while (($line = fgets($file)) !== false) {
                $data = explode(",", trim($line));
                if (count($data) == 5) {
                    list($id, $nombre, $edad, $actividad, $precioPagado) = $data;
                    $inscripcion = new Inscripcion($id, $nombre, $edad, $actividad, $precioPagado);
                    $inscripciones[] = $inscripcion;
                }
            }
            fclose($file);
        }

        return $inscripciones;
    }
?>