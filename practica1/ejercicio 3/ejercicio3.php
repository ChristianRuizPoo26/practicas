<?php
//variables
$alumno = "";
$curso = "";
$horas = "";
//ENTRADA
$alumno = "Christian";
$curso = "PHP";
$horas = 40;
//SALIDA
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="card">
        <h1>Carné de alumno</h1>
        <h5>Carné generado con HTML, PHP y CSS</h5>
        <p>
            Alumno: <?= $alumno ?><br>
            Curso: <?= $curso ?> <br>
        </p>
        <h3>Horas cursadas: </h3>
        <p>
            <?= $horas ?> horas
        </p>
    </div>

</body>

</html>