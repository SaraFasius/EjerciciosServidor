<?php
//Valor entero
$var=5;
var_dump($var);
echo "<br>";

//Valor reales o decimales
$var=5.25;
var_dump($var);
echo "<br>";

//Valor String
$var="Mi nombre";
var_dump($var);
echo "<br>";

$var='Otro String mi nombre';
var_dump($var);
echo "<br>";

//Valor null
$var=null;
var_dump($var);
echo "<br>";

//Valor boolean
$var=true;
var_dump($var);
echo "<br>";
$var=false;
var_dump($var);
echo "<br>";

//Valores arrays
$var=[1,2.4,true,false,null,"Maria",[1,2,3]];
var_dump($var);
echo "<br>";

//Valores de tipo Objeto
class Persona{
    public $nombre;
    public $edad;

}
$persona=new Persona();
var_dump($persona);


?>
