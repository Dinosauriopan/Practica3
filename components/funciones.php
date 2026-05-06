<?php

function leerCSV($ruta, $delimitador = ",") {
    $datos = [];

    if (($archivo = fopen($ruta, "r")) !== FALSE) {

        $cabecera = fgetcsv($archivo, 1000, $delimitador);

        while (($fila = fgetcsv($archivo, 1000, $delimitador)) !== FALSE) {
            $datos[] = array_combine($cabecera, $fila);
        }

        fclose($archivo);
    }

    return $datos;
}

function generarCards($datos) {

    for ($i = 0; $i < count($datos); $i++) {

        $clase = ($i == 0) ? "card destacada" : "card";

        echo "<div class='$clase'>";

        $primero = true;

        foreach ($datos[$i] as $clave => $valor) {

            // Primera columna como título
            if ($primero) {
                echo "<h2>$valor</h2>";
                $primero = false;
            } else {
                echo "<p><strong>$clave:</strong> $valor</p>";
            }
        }

        echo "</div>";
    }
}

?>