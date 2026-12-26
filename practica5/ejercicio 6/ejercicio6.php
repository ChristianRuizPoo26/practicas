<?php
$entradas  = 3;
$tipo      = 'senior';
$precio    = match ($tipo) {
    'adulto'   => 9,
    'infantil' => 6,
    'senior'   => 5.5,
    default    => 9,
};
$dia       = 'lunes';
$descuento = ($dia == 'miercoles') ? 50 : 0;
if ($descuento == 50) {
    $clase   = 'ok';
    $mensaje = 'Dia del espectador';
} else {
    $clase   = 'aviso';
    $mensaje = 'Sin descuento';
}
$total = $precio - (($precio * $descuento) / 100);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .titulo { color: #1F5FAE; }
        .caja { border-color: #1F5FAE; }
    </style>
</head>
<body>

    <div class="caja">
        <h3 class="titulo">Entradas del cine</h3>
        <table class="tabla">
            <tr><th>Dato</th><th>Valor</th></tr>
            <tr><td>Tipo de entrada</td><td><?= $tipo ?></td></tr>
            <tr><td>Entradas</td><td class="num"><?= $entradas ?></td></tr>
            <tr><td>Precio unitario</td><td class="num"><?= $precio ?> €</td></tr>
            <tr><td>Día</td><td><?= $dia ?></td></tr>
            <tr><td>Descuento</td><td class="num"><?= $descuento ?> %</td></tr>
            <tr><td>Total</td><td class="num"><?= $total ?> €</td></tr>
        </table>
        <p class=<?= $clase ?>><?= $mensaje ?></p>
    </div>

</body>
</html>
