<?php
function factorial(int $num): int{
   //Caso base
    if($num ==1){
        return 1;
    }
    //Situación recursiva
    return $num * factorial($num-1);
}

$num=rand(1,10);
$f=factorial($num);
echo "<h1>El factorial de $num es $f</h1> ";
echo "<hr>";

function factorial2(int $num2): int{
    return  $num2==1? 1 : $num2* factorial2($num2-1);
}

$num2=rand(1,10);
$f=factorial2($num2);
echo "<h1>El factorial de $num2 es $f</h1> ";

