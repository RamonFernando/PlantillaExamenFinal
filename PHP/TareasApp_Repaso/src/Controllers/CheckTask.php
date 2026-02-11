<?php

        function checkTaskWrapper(){
            message("Marcar tarea como completada/pendiente");

            $path = getPathTask();
            $tasks = loadJson($path);

            if (!isValidateTask($tasks)) {
                message("No hay tareas para actualizar estado.");
                printPressEnterToContinue();
                return;
            }

            // Usar do-while para pedir ID hasta que sea válido y exista (consistente con Delete.php)
            do {
                showNameTask($tasks);
                message("Ingrese el ID de la tarea que desea marcar: ");
                $input = trim(fgets(STDIN));

                if (!is_numeric($input)) {
                    message("El ID debe ser un número. Por favor, ingrese un ID válido.");
                    continue;
                }

                $id = (int)$input;
                $found = false;
                $taskToUpdate = null;

                // Buscar la tarea
                foreach ($tasks as $task) {
                    if ($task->getId() == $id) {
                        $found = true;
                        $taskToUpdate = $task;
                        break;
                    }
                }

                if (!$found) {
                    message("No se encontró una tarea con ese ID. Por favor, ingrese un ID válido.");
                }
            } while (!$found);

            // Si llegamos aquí, tenemos una tarea válida
            // Usar do-while para validar el estado hasta que sea válido
            do {
                echo "Estado actual: " . ($taskToUpdate->getStatus() ? "Completada" : "Pendiente") . "\n";
                echo "Nuevo estado (s para completada, n para pendiente): ";
                $statusInput = strtolower(trim(fgets(STDIN)));

                if (!validateStatusInput($statusInput)) {
                    message("El estado no es válido. Por favor, ingrese 's' para completada o 'n' para pendiente.");
                }
            } while (!validateStatusInput($statusInput));

            $taskToUpdate->setStatus(tryParseStatus($statusInput));
            saveJson($path, $tasks);
            message("Estado de la tarea actualizado correctamente.");
            printPressEnterToContinue();
        }
?>