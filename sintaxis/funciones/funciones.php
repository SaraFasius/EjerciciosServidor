<?php
function sumar(int $a, int $b):int{
    $resultado = $a + $b;
    return $resultado;
}

/***
 * Según la hora mostrará un mensaje de Buenos días 6-14, Buenas tardes, 15-20 y Buenas noches 21-5
 * @param int $hora Es la hora para generar el saludo
 * @return string Devuelve el saludo
 */
function saludar(int $hora):string{
    $saludo="Son las $hora, ";
    $saludo.=match ($hora){
        6,7,8,9,10,11,12,13,14 => "Buenos días",
        15,16,17,18,19,20=> "Buenas tardes",
        21,22,23,24,1,2,3,4,5=> "Buenas noches",
    };
    return $saludo;
}

/***
 * Según la hora mostrará un mensaje de Buenos días 6-14, Buenas tardes, 15-20 y Buenas noches 21-5
 * @param int $hora Es la hora para generar el saludo
 * @return string Devuelve el saludo
 */
function saludar2(int $hora):string{
    $saludo="Son las $hora, ";
    $saludo.=match (true){
        $hora>=6 && $hora<=14 =>"Buenos días",
        $hora>=15 && $hora<=20 =>"Buenas tardes",
        default =>"Buenas noches",
    };
    return $saludo;
}
?>


