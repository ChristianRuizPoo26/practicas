<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
    <style>
        body {
            background-color: #f2f2f2;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px;
        }

        .caja {
            max-width: 420px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333333;
        }

        p {
            font-size: 16px;
            line-height: 1.5;
            color: #666666;
        }
    </style>
</head>

<body>
    <div class="caja">
        <h3 class="titulo">Ejercicio 2</h3>
        <p>
            Tarjeta de presentación.
        </p>
        <div>
            <?php
            $lenguaje = "PHP";
            echo "Mi lenguaje favorito es $lenguaje";
            ?>
        </div>
        <h4>
            Segunda parte
        </h4>
        <div>
            <p>
                <?php
                $variable = 26;
                echo " texto entre \" y \". <br> La variable es: " . $variable;
                ?>
            </p>
        </div>
</body>

</html>