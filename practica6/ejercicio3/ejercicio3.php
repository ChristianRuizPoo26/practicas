<?php
$capitalInicial = 1000;
$interesAnual = 0;
$anios = 5;
$capitalFinal = $capitalInicial * pow(1 + $interesAnual / 100, $anios);
$interesGanado = $capitalFinal - $capitalInicial;
$rentabilidad = round(($interesGanado / $capitalInicial) * 100, 2);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .titulo { color: #1F5FAE; }
        .caja { border-color: #1F5FAE; }
    </style>
</head>
<body>

    <div class="caja">
        <h3 class="titulo">Interés compuesto</h3>
        <table class="tabla">
            <tr><th>Concepto</th><th>Valor</th></tr>
            <tr><td>Capital inicial</td><td class="num"><?= $capitalInicial ?> €</td></tr>
            <tr><td>Interés anual</td><td class="num"><?= $interesAnual ?> %</td></tr>
            <tr><td>Años</td><td class="num"><?= $anios ?></td></tr>
            <tr><td>Capital final</td><td class="num"><?= number_format($capitalFinal, 2) ?> €</td></tr>
            <tr><td>Intereses ganados</td><td class="num"><?= number_format($interesGanado, 2) ?> €</td></tr>
            <tr><td>Rentabilidad total</td><td class="num"><?= $rentabilidad ?> %</td></tr>
        </table>
    </div>

</body>
</html>