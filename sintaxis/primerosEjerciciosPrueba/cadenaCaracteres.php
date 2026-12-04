<?php

$nombre="Nieves";
$len=strlen($nombre);
echo "<h1>$nombre tiene $len bytes</h1>";


$nombre= "María Nuñez";
$len=mb_strlen($nombre);
echo "<h1>$nombre tiene $len bytes</h1>";


$password="1234";
$len=mb_strlen($password);
echo "<h1>El \$password tiene $len bytes</h1>";

$nombre="María";
$texto=<<<FIN
<pre>En un lugar de la 'mancha' de cuyo nombre no me acuerdo has oido $nombre</pre>
FIN;
echo "<h1>$texto</h1>";

$nombre="María";
$texto=<<<FIN
<pre>En un lugar de \nla 'mancha' de \ncuyo nombre \nno me acuerdo \nhas oido $nombre</pre>
FIN;
echo "<h1>$texto</h1>";
?>