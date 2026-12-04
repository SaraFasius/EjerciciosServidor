<?php
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */
const EDAD_MIN = 18;
$edad = rand(1, 90);
$mensaje = "";

if ($edad < EDAD_MIN) {
    $mensaje = "Con $edad años eres menor de edad";
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
    <style>
        .edad {
            font-weight: bold;
        }

        .mensaje {
            color: red;
        }
    </style>
</head>
<body>
<div class="container">

    <section class="box">
        <h2>Enunciado</h2>
        <p>El enunciado: Crea un programa PHP que genere una edad aleatoria y compruebe si corresponde a una persona
            menor de edad.
            Requisitos:
            Genera una edad aleatoria entre 1 y 90 años utilizando rand().
            Mostramos la edad en negrita
            Si la edad es menor de 18 años, muestra el mensaje «Menor de edad» en color rojo. </p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p class="edad"><?= $edad ?></p>
        <br>
        <p class="mensaje"><?= $mensaje ?></p>
    </section>
</div>
</body>
</html>
