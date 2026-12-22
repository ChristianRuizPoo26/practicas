<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .ficha strong {
            color: #1F5FAE;
        }
    </style>
</head>

<body>

    <div class="ficha">

        <?php
        define('PI', 3.14159265);
        define('VUELTAS', 3);
        $radio = 25; //Vriable en metros
        $perimetro = 2 * PI * $radio;
        $area =  PI * ($radio ** 2);
        $recorrido = $perimetro * VUELTAS;
        echo "<h3>Pista circular (Radio = $radio m)</h3>";
        echo "Perimetro: <strong>" . number_format($perimetro, 2) . " m </strong></br>";
        echo "Área: <strong>" . number_format($area, 2) . "</strong> m^2</br>";
        echo "Recorrido en " . VUELTAS . " vueltas: <strong>" . number_format($recorrido, 2) . "</strong> m";
        ?>

    </div>

</body>

</html>