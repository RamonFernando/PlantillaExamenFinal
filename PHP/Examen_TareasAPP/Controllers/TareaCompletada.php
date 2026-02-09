<?php
    function marcarTareaCompletada($tareas, $id) {
        /*if ($id === '' || $id === null) {
            echo "El ID no puede estar vacio.\n";
            return $tareas;
        }
        
        if(!ctype_digit($id)){ // valida digitos del 0-9
            echo "El ID debe ser un numero valido1.\n";
            return $tareas;
        }*/
        
        $id = (int)$id;
        foreach ($tareas as $tarea) {
            if($tarea->getId() == $id ){
                if($tarea->getCompletada()){
                    echo "La tarea con ID '$id' ya esta marcada como completada.\n";
                    return $tareas;
                }
                $tarea->setCompletada(true);
                echo "Tarea con ID '$id' marcada como completada correctamente.\n";
                return $tareas;
            }
        }
        echo "Tarea con ID '$id' no encontrada. \n";
        return $tareas;
    }

    function marcarTareaCompletadaWrapper(){
        
        $ruta = getRutaTareas();    // Ruta del archivo JSON
        $tareas = cargarTareas();   // Cargas el Json (CargarJson)
        
        printTitle("Marcar Tarea Completada");
        echo "Ingrese el Id de la tarea a marcar como completada: ";
        $id = trim(fgets(STDIN));
                    
        /*if($id === '' || $id === null) {
            echo "El ID no puede estar vacio.\n";
            return $tareas;
        }
        if(!ctype_digit($id)){ // valida digitos del 0-9
            echo "El ID debe ser un numero valido2.\n";
            return $tareas;
        }*/
        if (esEnter($id)) return $tareas;
        if (!validarId($id)) {
            echo "El ID no puede estar vacio o debe ser numerico y mayor que 0.\n";
            printPressEnterToContinue();
            return $tareas;
        }

        $id = (int)$id;
        $tareas = marcarTareaCompletada($tareas, $id);
        
        guardarJson($ruta, $tareas);
        printPressEnterToContinue();
        listarTareas($tareas);
    }
?>