<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);

$cont=1;
$lista="";
while($cont<=50){
    $lista .= "$cont - ";
    $cont++;
}
$lista=substr($lista,0,-3);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<div class="container">

    <section class="box">
        <h2>Enunciado</h2>
        <p>El enunciado: Realiza un programa PHP que muestre los números naturales comprendidos entre 1 y 50, ambos incluidos.

            Requisitos:

            Utiliza obligatoriamente un bucle while.
            Emplea una variable cont que comience en 1.
            Muestra cada número en una línea diferente.
            Al finalizar, muestra un mensaje indicando que la cuenta ha terminado.</p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
            <?=$lista?>
    </section>

</div>

</body>
</html>

