<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
//Dado un número del -3 al 3 decir si es negativo, positivo o 0.

$numero=rand(-3,3);
$mensaje= "";

switch ($numero) {
    case-3:
    case -2:
    case -1:
        $mensaje="El $numero es negativo";
        break;
    case 0:
        $mensaje="El $numero es 0";
        break;
    case 1:
    case 2:
    case 3:
        $mensaje="El $numero es positivo";
        break;
}
echo "<h1>Con  el switch : .$mensaje</h1>";

switch (true) {
    case $numero<0:
            $mensaje="El $numero es negativo";
            break;
    case ($numero>0):
        $mensaje="El $numero es positivo";
        break;
    default:
        $mensaje="El $numero es el 0";
}
 echo "<h1>Con  el switch con expresiones: .$mensaje</h1>";


$mensaje=match($numero){
    1,2,3=>"El $numero es positivo",
    -1,-2,-3=>"El $numero es negativo",
    0=>"El $numero es 0",
};
echo "<h1>Con  el match: .$mensaje</h1>";

//Como me obliga a que la comparación sea estricta, no puede comparar un valor numérico con un boolean entonces te obliga a pasarle un true o false
$mensaje=match(true){
    $numero<0=>"El $numero es negativo",
    $numero>0=>"El $numero es positivo",
    $numero==0=>"El $numero es 0",
};

echo "<h1>Con  el match con expresiones: .$mensaje</h1>";
