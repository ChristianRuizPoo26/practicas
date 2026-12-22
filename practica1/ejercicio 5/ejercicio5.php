<?php
$mascota = "michi";
$sonido = "miau";
$color = "#C2410C"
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
        <h3> Mi mascota </h3>
        <div>
            <?php
            // comillas dobles
            echo "mi mascota es un $mascota, y hace $sonido </br>";
            // comillas simples
            echo 'mi mascota es un $mascota, y hace $sonido</br>';
            // dobles fuera simples dentro
            echo "el $mascota dijo: '$sonido'</br>";
            // simples fuera dobles dentro
            echo 'mi libro favorito es: "Platero y yo"';
            echo "<span style='color: $color'> el $mascota es naranja.</span>"

            ?>
        </div>
    </div>

</body>

</html>