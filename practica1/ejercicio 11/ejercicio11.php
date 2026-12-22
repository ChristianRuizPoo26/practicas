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
            $version = phpversion();
            $sistema = PHP_OS;
            $interfaz = php_sapi_name();
            $memoria = ini_get('memory_limit');
            $subida = ini_get('upload_max_filesize');
            echo "<p>Versión: <strong>{$version}</strong></p>";
            echo "<p>Sistema: <strong>{$sistema}</strong></p>";
            echo "<p>Interfaz: <strong>{$interfaz}</strong></p>";
            echo "<p>Memoria: <strong>{$memoria}</strong></p>";
            echo "<p>Subida: <strong>{$subida}</strong></p>";
            ?>
        </div>
    </div>

</body>

</html>