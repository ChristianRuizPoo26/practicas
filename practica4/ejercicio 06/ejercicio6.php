<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .titulo {
            color: #1F5FAE;
        }
    </style>
</head>

<body>

    <div class="caja">

        <?php
        $mes = 2;
        $estacion = match ($mes) {
            12, 1, 2 => "Invierno",
            3, 4, 5 => "Primavera",
            6, 7, 8 => "Verano",
            9, 10, 11 => "Otoño",
            default => "Mes no válido"
        };
        $color = match ($mes) {
            12, 1, 2 => "#1F5FAE",
            3, 4, 5 => "#167D57",
            6, 7, 8 => "#C4620A",
            9, 10, 11 => "#8A4B1F",
            default => "#B3261E"
        };
        echo "<p>el mes: $mes corresponde a <strong color = \"$color\">$estacion</strong></p>"
        ?>

    </div>

</body>

</html>