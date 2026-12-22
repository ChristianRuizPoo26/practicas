<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .caja a {
            color: #C4620A;
        }
    </style>
</head>

<body>

    <div class="caja">

        <?php
        $web = 'https://www.mozilla.org/es-ES/';
        echo '<p>Aprobados: "El 90 % de la clase supera la práctica"</p>';
        echo "<p>Dijo el profe: 'Quien no se equivoca no aprende'</p>";
        echo 'texto con apóstrofo Don\'t panic</br>';
        echo "<a href=\"$web\" target = \"_blank\">Consulta la documentación</a></p>";
        ?>

    </div>

</body>

</html>