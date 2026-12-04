<?php
$num=null;
$num_generados=1;
const NUM=13;
    while($num!=NUM){
    $num=rand(1,20);
    $num_generados++;
}

echo "<h1>He tenido que generar $num_generados hasta obtener el ".NUM."</h1>";


    do{
        $num=rand(1,20);
        $num_generados++;
    }while($num!=NUM);
echo "<h1>El ".NUM." lo he generado a la $num_generados hasta obtener el ".NUM."</h1>";