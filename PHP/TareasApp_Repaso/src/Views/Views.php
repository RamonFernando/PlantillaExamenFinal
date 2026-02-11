<?php
        function ShowMenuTask(){
            
        // Limpiar la consola (Windows: cls, Unix-like: clear)
        if (strncasecmp(PHP_OS_FAMILY, 'Windows', 7) === 0) {
            system('cls');
        } else {
            system('clear');
        }
            echo "\n=====================================\n";
            echo "Bienvenido a la lista de tareas: \n";
            echo "
            Menu de Tareas:
            1. Crear Tarea
            2. Mostrar Tareas
            3. Actualizar Tarea
            4. Eliminar Tarea
            5. Marcar Tarea Completada
            0. Salir\n";

            echo "\n=====================================\n";
            echo "\nPor favor, ingrese su elección: ";
        }

        function message($msg){
            echo $msg . "\n";
        }

        function printPressEnterToContinue(){
            echo "Presione Enter para continuar...";
            fgets(STDIN);
        }
        function showNameTask(array $tasks){
            if(!isValidateTask($tasks)){ // empty
                message("No hay tareas pendientes");
                printPressEnterToContinue();
                return;
            }
            message("Lista de tareas:");
            foreach($tasks as $task){
                if($task instanceof Task) // validar que es una instancia de Task
                    echo "ID: " . $task->getId() . " - Título: " . $task->getTitle() . "\n";
            }
            printPressEnterToContinue();
        }
?>