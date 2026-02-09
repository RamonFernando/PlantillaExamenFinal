<?php

        function createTaskFromInput (){
            // Implementar la lógica para crear una nueva tarea

            echo "Crear tarea";

            do { // Title
                echo "Ingrese el título de la tarea: ";
                $title = trim(fgets(STDIN));

                if (!validateInput($title))
                    message("El título no puede estar vacío. Por favor, ingrese un título válido.");
            
            } while (!validateInput($title));

            // Description
            echo "Ingrese la descripción de la tarea: ";
            $description = trim(fgets(STDIN));

            if(validateEmpty($description))
                $description = "Unknown";

            do{
                echo "Ingrese la fecha de vencimiento de la tarea: ";
                $date = trim(fgets(STDIN));
                
                if (!validateDate($date))
                    message("La fecha no es válida. Por favor, ingrese una fecha en formato YYYY-MM-DD.");
            
            }while(!validateDate($date));
            
            do{
                echo "Ingrese el estado de la tarea completada(s) o pendiente(n): ";
                $status = strtolower(trim(fgets(STDIN)));

                if (!validateStatusInput($status))
                    message("El estado no es válido. Por favor, ingrese 's' para completada o 'n' para pendiente.");

            }while (!validateStatusInput($status));

            $status = tryParseStatus($status);

            return createTask($title, $description, $date, $status);
        }

        function createTask($title, $description, $date, $status){
            return new Task(null, $title, $description, $status, $date);
        }
        
        function createTaskWrapper(){
            $path = getPathTask();                          // Obtener la ruta del archivo de tareas
            $tasks = loadJson($path);                 // Cargar las tareas existentes desde el archivo JSON
            
            $id = generateId($tasks);                // Generar un nuevo ID para la nueva tarea
            $task = createTaskFromInput();                  // Crear una nueva tarea a partir de la entrada del usuario
            $task->setId($id);                          // Asignar el ID generado a la nueva tarea
            $tasks[] = $task;                               // Agregar la nueva tarea al array de tareas
            
            saveJson($path, $tasks);           // Guardar las tareas actualizadas en el archivo JSON
            message("Tarea creada exitosamente.");
            printPressEnterToContinue();
        }
?>