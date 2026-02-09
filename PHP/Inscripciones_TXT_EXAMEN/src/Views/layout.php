<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inscripciones</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Inscripción a actividades</h1>

    <form action="insc.php" method="POST">
    Nombre: <input name="nombre" required><br>
    Edad: <input type="number" name="edad" required><br>
    Actividad:
    <select name="actividad">
        <option value="pintura">Pintura</option>
        <option value="musica">Música</option>
        <option value="robotica">Robótica</option>
    </select><br>
    Precio: <input type="number" step="0.01" name="precioPagado" required><br>
    <button type="submit" name="inscribirse" value="inscribirse">Inscribirse</button>
    </form>

    <h2>Resumen</h2>
    <p>Total recaudado: <?= $total ?> €</p>
    <p>Actividad más popular: <?= $actividadPopular ?> (<?= $num ?>)</p>

</body>
</html>
