<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6</title>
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
        <h3 class="titulo">Frases con comillas</h3>

        <div class="desde-php">
            <?php
            // declaración de variables
            $tema = "comillas";
            $color = "#1F5FAE";
            // procesos
            echo "hoy toca aprender sobre las $tema. </br>";
            echo 'hoy toca aprender sobre las $tema. </br>';
            echo "mi frase: 'programar es resolover problemas.</br>";
            echo 'mi libro: "Código limpio"</br>';
            echo "<span style='color: $color'>Esta linea es azul.</span>"
            ?>
        </div>
    </div>

</body>

</html>