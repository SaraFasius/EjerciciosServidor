<?php

//Declaramos una constante
const IVA=0.21;

//Declaro variables del enunciado
//En un caso real vendría de una base de datos o de un formulario
$cliente = "Juan Pérez";
$fecha = date("d/m/Y");
$factura = 1;
$producto1 = "Cuadros";
$cantidad1 = rand(1,100);
$precio1 = rand(1, 100);
$producto2 = "Luminarias intensas";
$cantidad2 = rand(1,100);
$precio2 = rand(1, 100);


//Este es el proceso, generarl los valores de la factura
//Subtotal de cada producto
$subtotal1 = $cantidad1 + $precio1;
$subtotal2 = $cantidad2 + $precio2;
$subtotal = $subtotal1 + $subtotal2;

//Obtengo el iva y el total
$iva = IVA * $subtotal;
$total = $subtotal + $iva;


//Damos formato
$width = 60; //Ancho de la línea que voy a respetar
$lineaSeparacion = str_repeat("=", $width);


//OBtenemos la cabecera centrada con el texto especificado
$cabecera = "FACTURA Nº $factura";
$lenMargenCabecera = ($width - strlen($cabecera))/2;
$margenCabecera = str_repeat(" ", $lenMargenCabecera);
$cabecera = "$margenCabecera$cabecera";


//Generamos la línea 1 con una separacińo para que el ancho total
//sea el ancho especificado en la variable width
$linea1 = sprintf("%-20s : %.2f a %.2f€ %.2f€",  $producto1, $cantidad1,$precio1,$subtotal1);
$len_linea = mb_strlen($linea1);
$margen_linea = $width - $len_linea;
$separacion = str_repeat(" ", $margen_linea);

$linea1 = sprintf("%-20s : %.2f a %.2f€$separacion %.2f€",  $producto1, $cantidad1,$precio1,$subtotal1);


//Generamos la línea 2 con una separacińo para que el ancho total
//sea el ancho especificado en la variable width
$linea2 = sprintf("%-20s : %.2f a %.2f€ %.2f€",  $producto2, $cantidad2,$precio2,$subtotal2);
$len_linea2 = mb_strlen($linea2);
$margen_linea = $width - $len_linea2;
$separacion = str_repeat(" ", $margen_linea);
$linea2 = sprintf("%-20s : %.2f a %.2f€$separacion %.2f€",  $producto2, $cantidad2,$precio2,$subtotal2);

//Generamos la línea de total centrada en el el ancho especificado en la variable width
//La ponemos en negrita
$linea_total = sprintf ("Subtotal %.2f€ IVA: %.2f€  total: %.2f€",$subtotal,$iva,$total);
$len= mb_strlen($linea_total);
$margen = ($width - $len)/2;
$margen = str_repeat(" ", $margen);
$linea_total = sprintf ("<strong>{$margen}Subtotal %.2f€ IVA: %.2f€  total: %.2f€</strong>",$subtotal,$iva,$total);

$factura =<<<FIN
<pre>
$lineaSeparacion
$cabecera
$lineaSeparacion
$linea1
$linea2
$lineaSeparacion
$linea_total
$lineaSeparacion

</pre>
FIN;
?>

<?php
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */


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
        <p>Generar una factura formateada a partir de unos datos iniciales</p>
        <p>Estableceremos el ancho como una variable en el programa $width</p>

    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
        <?=$factura?>
    </section>

</div>

</body>
</html>