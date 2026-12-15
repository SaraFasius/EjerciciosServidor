<?php
const IVA = 0.21;
$cliente = "Sara Fasius";
$fecha = date("d/m/Y");
$factura = 1;

$producto1 = "Cuadros";
$precio1 = rand(1, 100);
$cantidad1 = rand(1, 100);

$producto2 = "Luminarias intensas";
$precio2 = rand(1, 100);
$cantidad2 = rand(1, 100);

// Cálculos de subtotales e impuestos
$subTotal1 = $precio1 * $cantidad1;
$subTotal2 = $precio2 * $cantidad2;
$subTotalGeneral = $subTotal1 + $subTotal2;

$ivaTotal = $subTotalGeneral * IVA;
$totalGeneral = $subTotalGeneral + $ivaTotal;

// PRECIOS FORMATEADOS
$precio1Formateado = number_format($precio1, 2, ",", ".") . " €";
$precio2Formateado = number_format($precio2, 2, ",", ".") . " €";

$subTotal1Formateado = number_format($subTotal1, 2, ",", ".") . " €";
$subTotal2Formateado = number_format($subTotal2, 2, ",", ".") . " €";

$ivaFormateado = number_format($ivaTotal, 2, ",", ".") . " €";
$totalFormateado = number_format($totalGeneral, 2, ",", ".") . " €";

//Anchos fijos para la alineacion
$anchoProducto = 22;
$anchoCantidad = 5;
$anchoPrecio = 12;
$anchoTotales = 58;


$producto1Alineado = str_pad($producto1, $anchoProducto, " ", STR_PAD_RIGHT);
$producto2Alineado = str_pad($producto2, $anchoProducto, " ", STR_PAD_RIGHT);


$cantidad1Alineado = str_pad($cantidad1, $anchoCantidad, " ", STR_PAD_LEFT);
$cantidad2Alineado = str_pad($cantidad2, $anchoCantidad, " ", STR_PAD_LEFT);


$precio1Alineado = str_pad($precio1Formateado, $anchoPrecio, " ", STR_PAD_LEFT);
$precio2Alineado = str_pad($precio2Formateado, $anchoPrecio, " ", STR_PAD_LEFT);


$subTotal1Alineado = str_pad($subTotal1Formateado, $anchoTotales, " ", STR_PAD_LEFT);
$subTotal2Alineado = str_pad($subTotal2Formateado, $anchoTotales, " ", STR_PAD_LEFT);
$ivaAlineado       = str_pad($ivaFormateado, $anchoTotales, " ", STR_PAD_LEFT);
$totalAlineado     = str_pad($totalFormateado, $anchoTotales, " ", STR_PAD_LEFT);

// Longitud de la linea con el simbolo =
$cantidadLineas = 80;
$linea = str_repeat("=", $cantidadLineas);

$cabecera = "FACTURA Nª $factura";
$len_margen = ($cantidadLineas - strlen($cabecera)) / 2;
$margen = str_repeat(" ", $len_margen);
$cabecera = "$margen$cabecera";

// Contenido de la factura
$facturaContenido = <<<TEXTO
$linea
$cabecera
$linea
<b>Cliente:</b> $cliente
<b>Fecha:</b>   $fecha
<br>
<b>Producto 1:</b> $producto1Alineado <b>Cantidad:</b> $cantidad1Alineado <b>Precio:</b> $precio1Alineado
<b>Producto 2:</b> $producto2Alineado <b>Cantidad:</b> $cantidad2Alineado <b>Precio:</b> $precio2Alineado
$linea
<b>SubTotal 1:</b>  $subTotal1Alineado
<b>SubTotal 2:</b>  $subTotal2Alineado
<b>IVA (21%):</b>   $ivaAlineado
$linea
<b>Total:</b>       $totalAlineado
TEXTO;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/style.css">
    <title>FACTURA</title>
</head>
<body>
<pre>
<?=$facturaContenido?>
</pre>
</body>
</html>