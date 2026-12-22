<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .caja {
            border-color: #1F5FAE;
        }

        .titulo {
            color: #1F5FAE;
        }
    </style>
</head>

<body>

    <div class="caja">

        <h3 class="titulo">Calificación final</h3>

        <?php
        // variables
        $nota = 9;
        $asistencias = 80;
        // procesamiento
        if ($asistencias < 80) {
            echo "<p class = 'ko'>Sin derecho a evaluación (asistencia inferior al 80%)</p>";
        } elseif ($nota < 5) {
            echo "nota: " . $nota . " Asistencia: " . $asistencias . " %</br>";
            echo "<p class = 'ko'>Suspenso.</p>";
        } elseif ($nota < 7) {
            echo "nota: " . $nota . " Asistencia: " . $asistencias . " %</br>";
            echo "<p class = 'ok'>Aprobado.</p>";
        } elseif ($nota < 9) {
            echo "nota: " . $nota . " Asistencia: " . $asistencias . " %</br>";
            echo "<p class = 'ok'>Notable.</p>";
        } else {
            echo "nota: " . $nota . " Asistencia: " . $asistencias . " %</br>";
            echo "<p class = 'ok'>Sobresaliente.</p>";
        }
        ?>

    </div>

</body>

</html>