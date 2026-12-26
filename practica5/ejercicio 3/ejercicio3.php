<?php
define('IVA', 21);
$portatiles = 2;
$precioPortatil = 549;
$ratones = 5;
$precioRaton = 12.5;
$monitores = 2;
$precioMonitor = 139;
$subtotal = ($portatiles * $precioPortatil) + ($ratones * $precioRaton) + ($monitores * $precioMonitor);
$descuento = ($subtotal > 1000) ? 10 : 0;
$descontado = ($subtotal * $descuento) / 100;
$iva = (IVA * ($subtotal - $descontado)) / 100;
$total = ($subtotal - $descontado) + $iva;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .titulo {
            color: #1F5FAE;
        }

        .caja {
            border-color: #1F5FAE;
        }
    </style>
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Presupuesto de material informático</h3>
        <table class="tabla">
            <tr>
                <th>Concepto</th>
                <th>Importe</th>
            </tr>
            <tr>
                <td>Portátiles</td>
                <td class="num"><?= $portatiles ?></td>
            </tr>
            <tr>
                <td>Ratones</td>
                <td class="num"><?= $ratones ?></td>
            </tr>
            <tr>
                <td>Monitores</td>
                <td class="num"><?= $monitores ?></td>
            </tr>
            <tr>
                <td>Subtotal</td>
                <td class="num"><?= $subtotal ?></td>
            </tr>
            <tr>
                <td>Descuento</td>
                <td class="num"><?= $descontado ?> €</td>
            </tr>
            <tr>
                <td>Base imponible</td>
                <td class="num"><?= ($subtotal - $descontado) ?></td>
            </tr>
            <tr>
                <td>IVA (21 %)</td>
                <td class="num"><?= $iva ?></td>
            </tr>
            <tr>
                <td>Total</td>
                <td class="num"><?= $total ?></td>
            </tr>
        </table>
    </div>

</body>

</html>