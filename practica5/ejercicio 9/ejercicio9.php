<?php
const SEG_SOCIAL = 6.35;

$empleado        = 'Christian Ruiz';
$puesto          = 'Desarrollado web';
$salarioBruto    = 1800;
// tipo de IRPF
$tipo            = match (true) {
    $salarioBruto >= 2500 => 24,
    $salarioBruto >= 1500 => 15,
    $salarioBruto >= 1000 => 10,
    default               => 2
};
$seguridadSocial = ($salarioBruto * SEG_SOCIAL) / 100;
$irpf            = ($salarioBruto * $tipo) / 100;
$neto            = $salarioBruto - $seguridadSocial - $irpf;
$clase           = ($neto >= 1400) ? 'ok' : 'ko';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 9</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .titulo { color: #1F5FAE; }
    </style>
</head>
<body>

    <div class="caja">
        <h3 class="titulo">Nómina simplificada</h3>
        <table class="tabla">
            <tr><th>Concepto</th><th>Importe</th></tr>
            <tr><td>Empleado</td><td><?= $empleado ?></td></tr>
            <tr><td>Puesto</td><td><?= $puesto ?></td></tr>
            <tr><td>Salario bruto</td><td class="num"><?= $salarioBruto ?> €</td></tr>
            <tr><td>Seguridad Social (6.35 %)</td><td class="num">-<?= number_format($seguridadSocial, 2, ',', '.') ?> €</td></tr>
            <tr><td>IRPF (15 %)</td><td class="num">-<?= number_format($irpf, 2, ',', '.') ?> €</td></tr>
        </table>
        <p>Neto a percibir:
            <strong class=<?= $clase ?>><?= $neto ?> €</strong>
        </p>
    </div>

</body>
</html>