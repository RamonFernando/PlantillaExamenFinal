<?php

    function deleteTaskWrapper (){
        // Implementar la lógica para eliminar una tarea
        message("Eliminar tarea");
        $path = getPathTask();
        $tasks = loadJson($path);
        
        /*if(validateTask($tasks)){ // empty
            message("No hay tareas para eliminar.");
            printPressEnterToContinue();
            return;
        }*/
        

        do{
            showNameTask($tasks);
            message("Ingrese el ID de la tarea que desea eliminar: ");
            $input = trim(fgets(STDIN));

            if(!is_numeric($input)){
                message("El ID debe ser un número. Por favor, ingrese un ID válido.");
                continue;
            }

            $id = (int)$input;
            $taskExists = false;

            // Verificar si la tarea con el ID proporcionado existe
            foreach($tasks as $task){
                if($task->getId() == $id){
                    $taskExists = true;
                    break;
                }
            }
        if(!$taskExists){
            message("No se encontró una tarea con el ID proporcionado. Por favor, ingrese un ID válido.");
        }

        if($taskExists){
            $tasks = deleteTaskById($tasks, $id);
            // Reindexar el array para evitar índices huecos en el JSON
            $tasks = array_values($tasks);
            saveJson($path, $tasks);
            message("Tarea eliminada exitosamente.");
            printPressEnterToContinue();
        }
        }while(!$taskExists);
    }

    function deleteTaskById(array $tasks, int $id): array {
        for ($i = 0; $i < count($tasks) ; $i++) {
            if($tasks[$i]->getId() == $id){
                unset($tasks[$i]);
                break;
            }
        }
        return $tasks;
    }
    function deleteTaskById1($tasks, $id){
        return array_filter($tasks, fn($task) => $task->getId() != $id);
    }
    
?>