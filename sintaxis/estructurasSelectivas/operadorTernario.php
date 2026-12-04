<?php
$edad=rand(1,99);

$mensaje= ($edad>18)? "Tienes $edad años, eres mayor de edad": "Tienes $edad años, eres menor de edad";

$num1=rand(1,100);
$num2=rand(1,100);
$mayor=null;

$mayor= ($num1>$num2)? "El $num1 es mayor que $num2" : "El $num1 es menor que $num2";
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
        <h2>Enunciado</h2>
        <p>El enunciado: Utilizamos el operador ternario. Saber si una persona es mayor de edad o no. Generamos dos numeros y queremos saber cual es el mayor.</p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p><?=$mensaje?></p>
        <p><?=$mayor?></p>
    </section>

</div>

</body>
</html>
