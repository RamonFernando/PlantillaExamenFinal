<?php
        function ShowMenuTask(){
            
        system('cls');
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
?>