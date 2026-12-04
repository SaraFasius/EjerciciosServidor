<?php
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */
$temperatura = rand(10,35)."ºC";
$mensaje="";
$color="";

if($temperatura >25){
    $mensaje="Debe encenderse la refrigeración";
    $color="red";
}else{
    $mensaje="La temperatura es adecuada y la refrigeración permanece apagada";
    $color="green";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
</head>
<body>
    <div class="container">

        <section class="box">
            <h2>Ejercicio: Control de temperatura</h2>
            <p>
                Crea un programa que simule el control automático
                de refrigeración de una habitación.
            </p>
            <ul>
                <li>Genera una temperatura aleatoria entre
                    <strong>10 y 35 °C</strong> utilizando <code>rand()</code>.
                </li>
                <li>Muestra la temperatura generada en <strong>negrita</strong>.</li>
                <li>Si la temperatura supera los <strong>25 °C</strong>,
                    muestra un mensaje indicando que debe encenderse
                    la refrigeración, en color rojo.
                </li>
                <li>En caso contrario, muestra un mensaje indicando
                    que la temperatura es adecuada y la refrigeración
                    permanece apagada, en color verde.
                </li>
            </ul>
    </div>
    <!-- Sección para el resultado de PHP -->
    <div class="box">
        <h2>Resultado</h2>
        <hr>
        <p>Temperatura actual:<strong> <?=$temperatura?></strong></p>
        <p style="color: <?=$color?>"><?=$mensaje?></p>
    </div>
</body>
</html>
