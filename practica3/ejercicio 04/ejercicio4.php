<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">

        <?php
        echo '<p>El diario publicó: "Gran éxito en la convocatoria"</p>';
        echo "<p>Sócrates decía: 'Solo sé que no sé nada'</p>";
        $url = "https://educa.alpeformacion.com/pluginfile.php?file=%2F51551%2Fmod_folder%2Fcontent%2F0%2FPractica_03_Sintaxis_Delimitadores_y_Tablas_Dinamicas.pdf&amp;forcedownload=1";
        echo "<p>Visita la web oficial: " . "<a href=\"$url\" target = \" _blank\">ALPE formación</a></p>";
        ?>

    </div>

</body>

</html>