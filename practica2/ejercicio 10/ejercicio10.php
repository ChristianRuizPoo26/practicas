<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 10</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="ficha">

        <?php
        define('NOMBRE_DOCENTE', 'Ramón Abramo');
        define('CENTRO_FORMACION', 'ALPE formación');
        const ANIO_CURSO = 2026;
        echo "<h3>Datos del curso</h3>";
        echo "<p>Docente: <strongclass='dato'>" . NOMBRE_DOCENTE . "</strong></p>";
        echo "<p>Centro: <strongclass='dato'>" . CENTRO_FORMACION . "</strong></p>";
        echo "<p>Año del curso: <strongclass='dato'>" . ANIO_CURSO . "</strong></p>";
        // ANIO_CURSO = 2027;
        ?>

    </div>

</body>

</html>