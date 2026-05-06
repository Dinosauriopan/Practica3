<?php
require_once("../components/funciones.php");
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Videojuegos</title>
        <link rel="stylesheet" type="text/css" href="../style/tarjetas.css">
    </head>

    <body>

        <?php include_once("../components/headerInt.php"); ?>

        <h1 class="titulo">Las mejores videojuegos del mundo</h1>
        <div class="contenedor">
            <?php

            $videojuegos = leerCSV("../csv/videojuegos.csv");
            generarCards($videojuegos);

            ?>
        </div>

        <?php include_once("../components/footer.php"); ?>

    </body>
</html>