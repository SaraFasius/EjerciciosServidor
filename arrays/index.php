<?php
//CRUD Create Read Update Delete
//Crear un array vacío
$notas=array();
var_dump($notas);
$notas=[];
var_dump($notas);


//Crear un array con valores sin índices
$notas=[5,6,7,8,3,4,5,6];
var_dump($notas);

//Crear un array con valores con índices
$notas=[0=>1,1=>5,2=>6,3=>7,4=>8,5=>9,6=>10];
var_dump($notas);


//Crear un array con valores algún índice
$notas=[5,6,7,100=>8,3,6=>4,5,6];
var_dump($notas);
$notas[]=90;//Agregamos un nuevo elemento al array
var_dump($notas);



//Crear un array con 10 notas aleatorias
$notasAleatorias=[];
for($i=0;$i<10;$i++){
    $notasAleatorias[]=rand(1,10);
}
var_dump($notasAleatorias);

//Recorrer un array con foreach
foreach ($notasAleatorias as $indice => $valor) {
    echo "<p>El indice $indice vale $valor</p>";
}



//Sacar max. min y media

$notas1=[];
for ($i=0;$i<20;$i++){
    $notas1[]=rand(1,10);
}
$sumaNotas=array_sum($notas1);
$tamano=count($notas1);
$media= $sumaNotas/$tamano;
$notaMin=min($notas1);
$notaMax=max($notas1);

var_dump($notas1);

echo "<p>La nota mínima es $notaMin</p>";
echo "<p>La nota máxima es $notaMax</p>";
echo "<p>La nota media es $media</p>";




