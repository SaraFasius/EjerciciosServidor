<?php
const ALTURA_MIN=140;
const EDAD_MIN=12;
$edad=rand(8,25);
$altura=rand(100,200);
$mensaje="";
$color="";


if($edad<12){
    $mensaje="Acceso denegado por $edad años,EDAD MÍNIMA  ".EDAD_MIN." años";
    $color="red";
    //No hace falta valorarlo porque ya se ha comprobado anteriormente en el if anterior
}elseif ($altura<140){
    $mensaje="Acceso denegado por $altura cm, ALTURA MÍNIMA ".ALTURA_MIN ." cm";
    $color="red";
}else{
    $mensaje="Acceso permitido";
    $color="green";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso a la atracción</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
</head>
<body>
<div class="container">
    <div class="box">
        <h2>Ejercicio: Control de acceso a una atracción</h2>
        <p>
            Crea un programa PHP que controle el acceso a una
            atracción de un parque de diversiones según la
            edad y la altura de una persona.
        </p>
        <ul>
            <li>Genera una edad aleatoria entre
                <strong>8 y 25 años</strong> utilizando
                <code>rand()</code>.</li>
            <li>Genera una altura aleatoria entre
                <strong>100 y 200 cm</strong>.</li>
            <li>Muestra la edad y la altura generadas
                en <strong>negrita</strong>.</li>
            <li>Comprueba las condiciones en este orden:
                <ul>
                    <li>Si la edad es inferior a
                        <strong>12 años</strong>, deniega el acceso
                        por edad insuficiente.</li>
                    <li>Si tiene al menos 12 años, pero mide menos
                        de <strong>140 cm</strong>, deniega el acceso
                        por altura insuficiente.</li>
                    <li>En cualquier otro caso, permite
                        el acceso a la atracción.</li>
                </ul>
            </li>
            <li>Muestra el mensaje en <strong>rojo</strong>
                si el acceso está denegado y en
                <strong>verde</strong> si está permitido.</li>
        </ul>
    </div>

    <!-- Sección para el resultado de PHP -->
    <div class="box">
        <h2>Resultado</h2>
        <hr>

        <p>Edad: <strong><?=$edad?></strong> </p>

        <p>Altura: <strong><?=$altura?></strong> </p>

        <h2 style="color: <?=$color?>"><?=$mensaje?></h2>
    </div>
</div>
</body>
</html>
