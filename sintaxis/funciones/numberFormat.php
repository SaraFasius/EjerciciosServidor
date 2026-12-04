<?php
$valor=252554;
$valor2=252587.1257;

echo "<h1>$valor</h1>";
echo "<h1>$valor2</h1>";

//Quiero un formato de
$valor=number_format($valor,2,',','.');
$valor2=number_format($valor2,2,',','.');

echo "<h1>$valor</h1>";
echo "<h1>$valor2</h1>";
?>