<?php
    function showTasksWrapper(){
        $tasks = loadJson(getPathTask());
        if(empty($tasks)){
            message("No hay tareas pendientes");
            printPressEnterToContinue();
            return;
        }
        message("Lista de tareas:");
        showTasks($tasks);
        printPressEnterToContinue();
    }

    // Mostrar tareas
    function showTasks(array $tasks){
        foreach($tasks as $task)
            if($task instanceof Task)
                $task->toString();
    }
    
?>