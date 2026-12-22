<!-- comillas simples vs comillas dobles -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div>
        <h3> Comillas simples y dobles</h3>
        <div class="card">
            <?php
            // variables
            $nombre = "Cristian Ruiz";
            $curso = "Programación orientada a objetos en php";
            // prueba comillas dobles
            echo "Mi nombre es $nombre, soy un alumno </br>";
            // prueba comillas simples
            echo 'Mi nombre es $nombre, soy un alumno </br>';
            // mezclar comillas
            echo "el profesor dijo: 'Bienvenidos a ALPE'</br>";
            echo 'el curso se llama "desarrollo web"</br>'
            ?>
        </div>
</body>

</html>