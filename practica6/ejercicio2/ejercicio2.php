<?php
$ancho = 9;
$alto = 12;
$radio = 5;
// calculos rectángulo
$areaRect = $ancho * $alto;
$perimetroRect = ($ancho + $alto) * 2;
$diagonal = sqrt(($ancho ** 2) + ($alto ** 2));
// calculos círculo
$areaCirc = round(M_PI * ($radio ** 2));
$perimetroCirc = 2 * M_PI * $radio;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Figuras: rectángulo y círculo</h3>
        <table class="tabla">
            <tr>
                <th>Dato</th>
                <th>Valor</th>
            </tr>
            <tr>
                <td>Ancho del rectángulo</td>
                <td class="num"><?= $ancho ?> cm/td>
            </tr>
            <tr>
                <td>Alto del rectángulo</td>
                <td class="num"><?= $alto ?> cm</td>
            </tr>
            <tr>
                <td>Radio del círculo</td>
                <td class="num"><?= $radio ?> cm</td>
            </tr>
            <tr>
                <td>Área del rectángulo</td>
                <td class="num"><?= $areaRect ?> cm²</td>
            </tr>
            <tr>
                <td>Perímetro del rectángulo</td>
                <td class="num"><?= $perimetroRect ?> cm</td>
            </tr>
            <tr>
                <td>Diagonal del rectángulo</td>
                <td class="num"><?= $diagonal ?> cm</td>
            </tr>
            <tr>
                <td>Área del círculo</td>
                <td class="num"><?= number_format($areaCirc, 2, ',', '.') ?> cm²</td>
            </tr>
            <tr>
                <td>Longitud de la circunferencia</td>
                <td class="num"><?= number_format($perimetroCirc, 2, ',', '.') ?> cm</td>
            </tr>
        </table>
    </div>

</body>

</html>