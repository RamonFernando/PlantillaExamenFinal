<?php
function validarInscripcion($nombre, $edad, $actividad, $precio) {
    if (empty($nombre)) return "El nombre no puede estar vacío";
    if ($edad < 8) return "La edad debe ser mayor o igual a 8";
    $actividadesPermitidas = ["pintura", "musica", "robotica"];
    if (!in_array($actividad, $actividadesPermitidas)) return "Actividad no válida";
    if ($precio <= 0) return "El precio debe ser mayor que 0";
    return null;
}
