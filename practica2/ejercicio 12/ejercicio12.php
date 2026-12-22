<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 12</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .multa {
            color: #C0392B;
            font-size: 1.15em;
        }
    </style>
</head>

<body>

    <div class="ficha">

        <?php
        define('BIBLIO', 'Biblioteca Municipal');
        const DIAS = 15;
        const MULTA = 0.50; //euros
        $retraso = 4; //dias
        $total = $retraso * MULTA; //multa total en euros
        echo "<h3>Prestamo de libros</h3>";
        echo "<p>Biblioteca: <strong class='dato'>" . BIBLIO . "</strong></p>";
        echo "<p>Dias de préstamo: <strong class='dato'>" . DIAS . "</strong></p>";
        echo "<p>Multa por dia de retraso: <strong class='dato'>" . MULTA . "</strong> €</p>";
        echo "<p<Dias de retraso: <strong class='dato'>$retraso</strong> €</p>";
        echo "<p>Multa total: <strong class='multa'>$total €    </strong> </p>";
        ?>

    </div>

</body>

</html>