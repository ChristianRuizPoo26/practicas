<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .ficha {
            border: 2px solid #C4620A;
        }

        .ficha h3 {
            color: #C4620A;
        }
    </style>
</head>

<body>

    <div class="ficha">

        <?php
        $titulo = "El señor de los anillos";
        $anio = 2001;
        $nota = 8.8;
        $vista = true;
        echo "<h3>Ficha de película</h3>";
        echo "Titulo: <strong>{$titulo}</strong></br>";
        echo "Año: <strong>{$anio}</strong></br>";
        echo "Nota: <strong>{$nota}</strong> sobre 10</br>";
        echo "Estado: <strong>" . ($vista ? "Vista" : "Pendiente de ver") . "</strong></br>";
        ?>

    </div>

</body>

</html>