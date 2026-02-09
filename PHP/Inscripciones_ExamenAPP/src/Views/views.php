<?php
    function mostrarFormulario() {
        echo '<form method="POST" action="insc.php">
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
            </form>';
    }
    function procesarFormulario() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            require_once 'Controllers/nuevaInscripcion.php';
            obtenerInscripcion();
        }
    }
    function mostrarInscripciones() {
        require_once 'Services/cargarInscripciones.php';
        $inscripciones = cargarInscripciones("inscripciones.txt");

        if (count($inscripciones) == 0) {
            echo "<p>No hay inscripciones registradas.</p>";
            return;
        }

        echo '<table border="1">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Actividad</th>
                    <th>Precio Pagado</th>
                </tr>';
        foreach ($inscripciones as $inscripcion) {
            echo '<tr>
                    <td>' . htmlspecialchars($inscripcion->getId()) . '</td>
                    <td>' . htmlspecialchars($inscripcion->getNombre()) . '</td>
                    <td>' . htmlspecialchars($inscripcion->getEdad()) . '</td>
                    <td>' . htmlspecialchars($inscripcion->getActividad()) . '</td>
                    <td>' . htmlspecialchars($inscripcion->getPrecioPagado()) . '</td>
                </tr>';
        }
        echo '</table>';
    }

    function mostrarTotalRecaudado($actividad) {
        require_once 'Controllers/totalRecaudado.php';
        $total = totalRecaudado("inscripciones.txt", $actividad);
        echo "<p>Total recaudado por la actividad " . htmlspecialchars($actividad) . ": " . htmlspecialchars($total) . "</p>";
    }

    function registrarNuevaInscripcion() {
        mostrarFormulario();
        procesarFormulario();
        mostrarInscripciones();
        mostrarTotalRecaudado("pintura");
        mostrarTotalRecaudado("musica");
        mostrarTotalRecaudado("robotica");
    }
?>