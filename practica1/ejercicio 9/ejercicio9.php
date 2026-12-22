    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <title>Ejercicio 9</title>
        <link rel="stylesheet" href="estilos.css">
        <style>
            .titulo {
                color: #1F5FAE;
            }

            .caja {
                border-color: #1F5FAE;
            }
        </style>
    </head>

    <body>

        <div class="caja">
            <h3 class="titulo">Mi madre dice...</h3>

            <p class="aviso">Si algo falla, no pasa nada: ¡es lo que buscamos!</p>

            <div class="desde-php">
                <?php
                // echo "El alumno dijo: "¡ya funciona!"";
                echo "mi madre dice: 'estudia PHP'</br>";
                echo "mi madre dice: \"estudia PHP\"</br>";
                echo 'mi medre dice: "estudia PHP"</br>';
                ?>
            </div>
        </div>

    </body>

    </html>