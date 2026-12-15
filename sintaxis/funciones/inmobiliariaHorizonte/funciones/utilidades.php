<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

/**
 * @param int $meses meses de alquiler
 * @param float $precio precio por mes
 * @return float el precio del alquiler total
 */
function calcularAlquiler(int $meses, float $precio):float{
    $alquiler = $meses * $precio;
    $alquiler=(float)number_format($alquiler,2,'.','');
    return $alquiler;
}

function calcularFianza(int $meses ,float $precio):float{
    $fianza= $meses * $precio;
    $fianza=(float)number_format($fianza,2,'.','');
    return $fianza;
}

function calcularPresupuesto( float $fianza, float $alquiler, float $limpieza):float{
    $total =$fianza+$alquiler+$limpieza;
    $total=(float)number_format($total,2,'.','');
    return $total;
}

/**
 * @param string $ventaAlquiler Indica si el inmueble vale venta o alquiler
 * @param string $tipoBuscado Indica si el tipo es venta o alquiler y poder filtrarlos
 * @return bool devuelve true o false si coinciden tipoBuscado == ventaAlquiler
 */
function  mostrarInmueble(string $ventaAlquiler, string $tipoBuscado ):bool{
    if($tipoBuscado=="") {
        return true;
    }
    if ($tipoBuscado===$ventaAlquiler){
        return true;
    }
    return false;
}

function mostrarPrecio( float|string $precioMin, float|string $precioMax,float |string $precioInmueble ):bool{
  switch (true){
      case $precioMin=="" && $precioInmueble<=$precioMax:
          return true;
      case $precioMax=="" && $precioInmueble>=$precioMin:
          return true;
      case $precioInmueble>=$precioMin && $precioInmueble<=$precioMax:
          return true;
      default:
          return false;
  }
}

?>

