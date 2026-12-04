<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);

$cont=1;
$suma=0;
$mensaje="";
while($cont<=100){
    $suma+=$cont;
    $mensaje.="Acción $cont subtotal $suma <br> ";
    $cont++;
}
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
            <p>El enunciado: Realiza un programa PHP que calcule la suma de los primeros 100 números naturales, desde el 1 hasta el 100.
                Requisitos:
                Utiliza obligatoriamente la estructura while.
                Emplea una variable cont y otra acumuladora.
                En cada iteración, suma el número actual al acumulador.
                Muestra una tabla HTML con dos columnas:
                Iteración: número que estamos sumando.
                Suma acumulada: resultado de la suma hasta ese momento.
                Al finalizar, muestra el resultado total.</p>
        </section>
        <section class="box">
            <h2>Resultado</h2>
            <p><?=$mensaje?></p>
        </section>
    </div>
</body>
</html>