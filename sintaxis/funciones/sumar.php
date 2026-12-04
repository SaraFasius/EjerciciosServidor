<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
//Incluimos las funciones desde un fichero externo
require "funciones.php";

$num=rand(1,5);
$num2=rand(1,5);

echo "<h1>Voy  a sumar $num y $num2</h1>";

$suma=sumar($num,$num2);
echo"<h1>$num+$num2=$suma</h1>";

echo "<hr>";


echo saludar(6);
echo "<hr>";

echo saludar2($hora=rand(1,24));
echo "<hr>";

?>