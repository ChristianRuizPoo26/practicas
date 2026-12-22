<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 8</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Errores a propósito</h3>

        <p class="aviso">Si algo falla, no pasa nada: ¡es lo que buscamos!</p>

        <div class="desde-php">
            <?php
            // primera prueba
            //  echo "El alumno dijo: "¡ya funciona!"";

            // correcciones
            echo "El alumno dijo: '¡ya funciona!'</br>";
            echo "El alumno dijo: \"¡ya funciona!\"</br>";
            echo 'El alumno dijo: "¡ya funciona!"</br>';

            // segunda prueba
            echo "esta linea lleva su punto y coma</br>";
            echo "esta es la siguiente</br>";
            ?>
        </div>
    </div>

</body>

</html>