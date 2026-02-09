<?php
    function nuevaInscripcion($filename, $id, $nombre, $edad, $actividad, $precioPagado) {
        $inscripcion = new Inscripcion(
            $id, $nombre, $edad, $actividad, $precioPagado);
        $line = implode(",",
            array($inscripcion->getId(),
                    $inscripcion->getNombre(),
                    $inscripcion->getEdad(),
                    $inscripcion->getActividad(),
                    $inscripcion->getPrecioPagado()
                )) . "\n";

        file_put_contents($filename, $line, FILE_APPEND);
    }

    function obtenerInscripcion(){
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_POST["id"];
            $nombre = $_POST["nombre"];
            $edad = $_POST["edad"];
            $actividad = $_POST["actividad"];
            $precioPagado = $_POST["precioPagado"];

            validarCampos($id, $nombre, $edad, $actividad, $precioPagado);
            nuevaInscripcion("inscripciones.txt",
                $id,
                $nombre,
                (int)$edad,
                $actividad,
                (float)$precioPagado);
        }
    }
?>