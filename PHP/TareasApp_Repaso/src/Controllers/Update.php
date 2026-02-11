<?php

    function updateTaskWrapper(){
        message("Actualizar tarea");

        $path = getPathTask();
        $tasks = loadJson($path);

        if (!isValidateTask($tasks)) {
            message("No hay tareas para actualizar.");
            printPressEnterToContinue();
            return;
        }

        // Usar do-while para pedir ID hasta que sea válido y exista
        do {
            showNameTask($tasks);
            message("Ingrese el ID de la tarea que desea actualizar: ");
            $input = trim(fgets(STDIN));

            if (!is_numeric($input)) {
                message("El ID debe ser un número. Por favor, ingrese un ID válido.");
                continue;
            }

            $id = (int)$input;
            $taskExists = false;
            $taskToUpdate = null;

            // Buscar la tarea
            foreach ($tasks as $task) {
                if ($task->getId() == $id) {
                    $taskExists = true;
                    $taskToUpdate = $task;
                    break;
                }
            }

            if (!$taskExists) {
                message("No se encontró una tarea con ese ID. Por favor, ingrese un ID válido.");
            }
        } while (!$taskExists);

        // Si llegamos aquí, tenemos una tarea válida
        message("Deje vacío para mantener el valor actual.");

        // Título: si ingresa algo, debe ser válido (do-while)
        do {
            echo "Título actual: {$taskToUpdate->getTitle()}\nNuevo título (vacío para mantener): ";
            $newTitle = trim(fgets(STDIN));
            
            // Mantener el valor actual
            if (validateEmpty($newTitle)) break;
            
            if (!validateInput($newTitle))
                message("El título no puede estar vacío. Por favor, ingrese un título válido o deje vacío para mantener el actual.");
            
        } while (!validateEmpty($newTitle) && !validateInput($newTitle));
        
        if (!validateEmpty($newTitle))
            $taskToUpdate->setTitle($newTitle);
        
        // Descripción: opcional, si ingresa algo se acepta (sin validación estricta)
        echo "Descripción actual: {$taskToUpdate->getDescription()}\nNueva descripción (vacío para mantener): ";
        $newDescription = trim(fgets(STDIN));
        if (!validateEmpty($newDescription)) 
            $taskToUpdate->setDescription($newDescription);
        
        // Fecha: si ingresa algo, debe ser válida
        do {
            echo "Fecha actual: {$taskToUpdate->getDate()}\nNueva fecha (YYYY-MM-DD, vacío para mantener): ";
            $newDate = trim(fgets(STDIN));
            
            if (validateEmpty($newDate)) break;
            
            if (!validateDate($newDate))
                message("La fecha no es válida. Por favor, ingrese una fecha en formato YYYY-MM-DD o deje vacío para mantener la actual.");
            
        } while (!validateEmpty($newDate) && !validateDate($newDate));
        
        if (!validateEmpty($newDate)) {
            $taskToUpdate->setDate($newDate);
        }

        // Estado: si ingresa algo, debe ser válido
        do {
            echo "Estado actual: " . ($taskToUpdate->getStatus() ? "Completada" : "Pendiente") . "\n";
            echo "Nuevo estado (s para completada, n para pendiente, vacío para mantener): ";
            $statusInput = strtolower(trim(fgets(STDIN)));

            if (validateEmpty($statusInput)) break;

            if (!validateStatusInput($statusInput))
                message("El estado no es válido. Por favor, ingrese 's' para completada o 'n' para pendiente, o deje vacío para mantener el actual.");
            
        } while (!validateEmpty($statusInput) && !validateStatusInput($statusInput));

        if (!validateEmpty($statusInput))
            $taskToUpdate->setStatus(tryParseStatus($statusInput));
        
        saveJson($path, $tasks);
        message("Tarea actualizada exitosamente.");
        printPressEnterToContinue();
    }
?>