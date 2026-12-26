<?php
$socio     = 'Christian Ruiz';
$plan      = 'premium';
$esAntiguo = false;
$edad      = 70;
switch ($plan) {
    case 'basico':
        $cuota = 25;
        break;
    case 'premium':
        $cuota = 45;
        break;
    default:
        $cuota = 60;
}
$descuento = ($esAntiguo == true || $edad > 65) ? 10 : 0;
$total     = ($cuota - (($cuota * $descuento) / 100));
if ($descuento == 10) {
    $clase   = 'ok';
    $mensaje = 'descuento del 10% aplicado';
} else {
    $clase   = 'aviso';
    $mensaje = 'Sin descuento';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 5</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="caja">
        <h3 class="titulo">Cuota del gimnasio</h3>
        <table class="tabla">
            <tr><th>Dato</th><th>Valor</th></tr>
            <tr><td>Socio</td><td><?= $socio ?></td></tr>
            <tr><td>Plan</td><td><?= $plan ?></td></tr>
            <tr><td>Cuota base</td><td class="num"><?= $cuota ?> €</td></tr>
            <tr><td>Descuento</td><td class="num"><?= $descuento ?> %</td></tr>
            <tr><td>Total a pagar</td><td class="num"><?= $total ?> €</td></tr>
        </table>
        <p class= <?= $clase ?> ><?= $mensaje ?></p>
    </div>

</body>
</html>