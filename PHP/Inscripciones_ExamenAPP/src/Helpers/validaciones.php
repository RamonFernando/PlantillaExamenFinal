<?php
    function validarCampos($id, $nombre, $edad, $actividad, $precioPagado) {
        if(empty($id) || empty($nombre) || empty($edad) || empty($actividad) || empty($precioPagado)) {
            echo "Todos los campos son obligatorios.";
            return;
        }
        if(!is_numeric($edad) || !is_numeric($precioPagado)) {
            echo "La edad y el precio pagado deben ser números.";
            return;
        }
        if($edad < 0 || $precioPagado < 0) {
            echo "La edad y el precio pagado no pueden ser negativos.";
            return;
        }
        if($edad < 8){
            echo "La edad mínima para inscribirse es 8 años.";
            return;
        }
        if($actividad != "pintura" && $actividad != "musica" && $actividad != "robotica"){
            echo "La actividad seleccionada no es válida.";
            return;
        }
    }
    function validarCamposSinEspacios($id, $nombre, $edad, $actividad, $precioPagado) {
        $nombre = trim($nombre);
        $actividad = trim($actividad);
        return array($id, $nombre, $edad, $actividad, $precioPagado);
    }
?>