<?php
require_once __DIR__ . '/../Controllers/cargarInscripciones.php';
require_once __DIR__ . '/../Controllers/nuevaInscripcion.php';
require_once __DIR__ . '/../Controllers/totalRecaudado.php';
require_once __DIR__ . '/../Controllers/actividadMasPopular.php';

const DATA_FILE = __DIR__ . '/../data/inscripciones.txt';

function mostrarPaginaPrincipal() {
    $inscripciones = cargarInscripciones(DATA_FILE);
    [$actividadPopular, $num] = actividadMasPopular($inscripciones);
    $total = 0;
    foreach ($inscripciones as $i) $total += $i["precio"];
    include __DIR__ . '/layout.php';
}

function procesarFormulario() {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $error = nuevaInscripcion(
            DATA_FILE,
            $_POST["nombre"],
            (int)$_POST["edad"],
            $_POST["actividad"],
            (float)$_POST["precioPagado"]
        );
    }
    mostrarPaginaPrincipal();
}
