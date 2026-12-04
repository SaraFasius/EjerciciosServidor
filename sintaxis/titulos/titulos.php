
<?php
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */

$size=rand(1,6);

$red=sprintf("%02x",rand(0,255)); /*Generamos un numero aleatorio y lo formateamos a hexadecimal*/
$green=sprintf("%02x",rand(0,255));
$blue=sprintf("%02x",rand(0,255));

$color=$red.$green.$blue;
$titulo="<h$size style='color:#$color'>Titulo en tamaño $size y color #$color</h$size>";



?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
</head>
<body>

<div class="container">

    <section class="box">
        <h2>Enunciado</h2>
        <p>El enunciado: Haz un programa que cada vez que lo cargue salga el titulo en un tamaño y en un color.</p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
        <?=$titulo?>
    <!--
        Aquí el resultado o parte de la vista
        Será html y php a veces solo visualizar variables

    -->
    </section>

</div>

</body>
</html>