<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }

        .ficha {
            width: 380px;
            background-color: #FFFFFF;
            border: 2px solid #1F5FAE;
            border-radius: 8px;
            padding: 16px;
        }

        .ficha h3 {
            margin-top: 0;
            color: #1F5FAE;
        }
    </style>
</head>

<body>

    <div class="ficha">

        <?php
        $producto = "Teclado mecánico";
        $precio = 49.95;
        $uds = 12;
        $disponible = true;
        echo "<h3>Ficha de producto (Giado)</h3>";
        echo "Producto: <strong>{$producto}</strong></br>";
        echo "Precio: <strong>{$precio}</strong>€</br>";
        echo "unidades: <strong>{$uds}</strong></br>";
        echo "Estado: <strong>" . ($disponible ? "En stock" : "Agotado") . "</strong></br>";
        ?>

    </div>

</body>

</html>