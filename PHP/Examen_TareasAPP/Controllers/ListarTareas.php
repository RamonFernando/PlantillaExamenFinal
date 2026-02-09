<?php
function listarTareas(array $tareas) {
    if (empty($tareas)) {
        echo "No hay tareas disponibles.\n";
        return;
    }

    foreach ($tareas as $tarea) {

        echo "ID: " . $tarea->getId() .  "\n";
        echo "Titulo: " . $tarea->getTitulo() . "\n";
        echo "Descripcion: " . $tarea->getDescripcion() . "\n";
        echo "Fecha: " . $tarea->getFecha() . "\n";
        echo "Completada: " . ($tarea->getCompletada() ? "Si" : "No") . "\n\n";
    }
    printPressEnterToContinue();
}

function listarTareasWrapper(){
    
    $tareas = cargarJson(getRutaTareas());
    
    printTitle("Listar Tareas");
    if(empty($tareas)){
        echo "No hay tareas disponibles.\n";
        return;
    }
    listarTareas($tareas);
}

?>