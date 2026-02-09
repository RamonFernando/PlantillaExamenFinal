<?php
    function mostrarFormularioInscripcion(){
?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="stylesheet" href="css/style.css">
            <title>Inscripciones</title>
        </head>
        <body>
            <h1>Bienvenidos a la inscripción a actividades</h1>
            <h2>Inscribirse</h2>
            <form action="insc.php" method="POST">
                <label for="id">ID:</label>
                <input type="text" id="id" name="id" required><br>

                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required><br>

                <label for="edad">Edad:</label>
                <input type="number" id="edad" name="edad" required><br>

                <label for="actividad">Actividad:</label>
                <select id="actividad" name="actividad" required>
                    <option value="pintura">Pintura</option>
                    <option value="musica">Música</option>
                    <option value="robotica">Robótica</option>
                </select><br>

                <label for="precioPagado">Precio Pagado:</label>
                <input type="number" step="0.01" id="precioPagado" name="precioPagado" required><br>

                <input type="submit" value="Inscribirse">
            </form>
        </body>
        </html>
<?php
}
