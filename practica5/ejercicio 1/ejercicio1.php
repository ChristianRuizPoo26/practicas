<?php
const IVA = 21;

$concepto = "Curso profesional de PHP";
$precio = 240;
$unidades = 2;

$base = $precio * $unidades;
$importeIva = $base + IVA / 100;
$total = $base + $importeIva;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Factura n.º 2026-045</h3>
        <table class="tabla">
            <tr>
                <th>Concepto</th>
                <th>Detalle</th>
            </tr>
            <tr>
                <td>Curso</td>
                <td><?= $concepto ?></td>
            </tr>
            <tr>
                <td>Unidades</td>
                <td class="num"><?= $unidades ?></td>
            </tr>
            <tr>
                <td>Precio unitario</td>
                <td class="num"><?= number_format($precio, 2, ',', '.') ?> €</td>
            </tr>
            <tr>
                <td>Base imponible</td>
                <td class="num"><?= number_format($base, 2, ',', '.') ?> €</td>
            </tr>
            <tr>
                <td>IVA (<?= IVA ?> %)</td>
                <td class="num"><?= number_format($importeIva, 2, ',', '.') ?> €</td>
            </tr>
            <tr>
                <td>Total</td>
                <td class="num"><?= number_format($total, 2, ',', '.') ?> €</td>
            </tr>
        </table>
    </div>

</body>

</html>