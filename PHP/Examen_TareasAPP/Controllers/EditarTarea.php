<?php
require_once __DIR__ . '/../Models/Tarea.php';
require_once __DIR__ . '/../Helpers/Helpers.php';

function editarTarea(array $tareas, int $id): array {

    // Buscar por ID
    $index = null;
    foreach ($tareas as $i => $t) {
        if ((int)$t->getId() === $id) {
            $index = $i;
            break;
        }
    }

    if ($index === null) {
        echo "Tarea con ID '$id' no encontrada.\n";
        return $tareas;
    }

    $tarea = $tareas[$index];

    // -------- TÍTULO --------
    do {
        echo "Ingrese el nuevo titulo (Enter para mantener): ";
        $nuevoTitulo = trim(fgets(STDIN));

        if ($nuevoTitulo === '') {
            $nuevoTitulo = $tarea->getTitulo();
        }

        if ($nuevoTitulo === '' || $nuevoTitulo === null) {
            echo "El titulo no puede estar vacio. Por favor, ingresa un titulo valido.\n";
            continue;
        }

        // Si quieres lower-case, ok. Si no, quítalo.
        $nuevoTitulo = mb_strtolower($nuevoTitulo);

        break;
    } while (true);

    $tarea->setTitulo($nuevoTitulo);

    // -------- DESCRIPCIÓN --------
    echo "Ingrese la nueva descripcion (Enter para mantener): ";
    $nuevaDescripcion = trim(fgets(STDIN));
    if ($nuevaDescripcion === '') {
        $nuevaDescripcion = $tarea->getDescripcion();
    }
    $tarea->setDescripcion($nuevaDescripcion);

    // -------- FECHA --------
    do {
        echo "Ingrese la nueva fecha (YYYY-MM-DD) (Enter para mantener): ";
        $nuevaFecha = trim(fgets(STDIN));

        if ($nuevaFecha === '') {
            $nuevaFecha = $tarea->getFecha();
            break;
        }

        if (!validarFormatoFecha($nuevaFecha) || !validarFecha($nuevaFecha)) {
            echo "La fecha no es valida. Debe ser YYYY-MM-DD y una fecha real (ej: 2026-02-03).\n";
            continue;
        }

        break;
    } while (true);

    $tarea->setFecha($nuevaFecha);

    // -------- ESTADO --------
    do {
        echo "Ingrese el nuevo estado (si/no) (Enter para mantener): ";
        $nuevoEstado = mb_strtolower(trim(fgets(STDIN)));

        if ($nuevoEstado === '') {
            $estadoFinal = (bool)$tarea->getCompletada();
            break;
        }

        if ($nuevoEstado !== 'si' && $nuevoEstado !== 'no') {
            echo "El estado debe ser 'si' o 'no'.\n";
            continue;
        }

        $estadoFinal = ($nuevoEstado === 'si');
        break;

    } while (true);

    $tarea->setCompletada($estadoFinal);

    // Reasignar por claridad (aunque al ser objeto ya se mutó)
    $tareas[$index] = $tarea;

    return $tareas;
}

function editarTareaWrapper(): array {

    $ruta  = getRutaTareas();
    $tareas = cargarTareas();

    printTitle("Editar Tarea");
    echo "Ingrese el Id de la tarea a editar: ";
    $id = trim(fgets(STDIN));

    if (esEnter($id)) return $tareas;

    if (!validarId($id)) {
        echo "El ID no puede estar vacio o debe ser numerico y mayor que 0.\n";
        printPressEnterToContinue();
        return $tareas;
    }

    $id = (int)$id;

    $tareas = editarTarea($tareas, $id);

    guardarJson($ruta, $tareas);

    echo "Tarea con ID '$id' editada exitosamente.\n";
    printPressEnterToContinue();
    listarTareas($tareas);

    return $tareas;
}
