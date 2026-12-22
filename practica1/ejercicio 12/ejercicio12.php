<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 11</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }

        .caja {
            width: 460px;
            background-color: #FFFFFF;
            border: 2px solid #1F5FAE;
            border-radius: 8px;
            padding: 16px;
            font-family: sans-serif;
        }

        .titulo {
            margin-top: 0;
            color: #1F5FAE;
        }

        .caja p {
            margin: 8px 0;
        }

        .ficha p {
            margin: 6px 0;
        }

        .ficha strong {
            color: #167D57;
        }
    </style>
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Ficha de mi servidor</h3>

        <div class="ficha">
            <?php /* AQUÍ VA VUESTRO PHP */
            $version = PHP_VERSION;
            $familia = PHP_OS_FAMILY;
            $zonaHoraria = date_default_timezone_get();
            $tiempo = ini_get('max_execution_time');
            $codificacion = ini_get('default_charset');
            echo "<p>Versión: <strong>{$version}</strong></p>";
            echo "<p>Familia: <strong>{$familia}</strong></p>";
            echo "<p>Zona Horaria: <strong>{$zonaHoraria}</strong></p>";
            echo "<p>Tiempo máximo: <strong>{$tiempo}</strong></p>";
            echo "<p>Codificación: <strong>{$codificacion}</strong></p>";
            ?>
        </div>
    </div>

</body>

</html>