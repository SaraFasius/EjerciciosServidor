
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */
$potencias ="";
$multiplos_5="";
for ($n=0; $n<20; $n++) {
    $rtdo= 2**$n;
    $potencias .= "2<sup>$n</sup>= $rtdo</br>";
}
for($n=1; $n<=100; $n++) {
    if ($n%5==0)
        $multiplos_5 .= "$n-";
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
        <h2>Enunciado</h2>
        <p>El enunciado.</p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
        <!--
            Aquí el resultado o parte de la vista
            Será html y php a veces solo visualizar variables

        -->
        <?=$potencias?>
        <h1>Multiplos de 5</h1>
        <?=$multiplos_5?>
    </section>

</div>

</body>
</html>