<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);

$num1=rand(1,100);
$num2=rand(1,100);

$resultado=match ($num1<=>$num2) {
    1=> "El $num1 es mayor que $num2<br>",
    0=> "El $num1 es igual que $num2 <br>",
    -1=> "El $num1 es menor que $num2<br>",
};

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
        <p>El enunciado: Utilizamos la nave espacial <=> para decir si los números son iguales, mayor o menor </p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p><?=$resultado?></p>

    </section>

</div>

</body>
</html>