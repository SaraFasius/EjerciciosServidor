<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */
$nota=rand(0,10);
$mensaje="";

$mensaje=match(true){
    $nota<=4 => "Tu nota $nota es suspenso",
    $nota===5 => "Tu nota $nota es suficiente",
    $nota===6 => "Tu nota $nota es bien",
    $nota===7 || $nota===8 => "Tu nota $nota es notable",
    $nota===9  || $nota===10 => "Tu nota $nota es sobresaliente",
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
        <p>El enunciado: Clasificación de notas**
            Genera una nota aleatoria entre 0 y 10 y utiliza match para mostrar su calificación:
            0–4: Suspenso
            5: Suficiente
            6: Bien
            7–8: Notable
            9–10: Sobresaliente </p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>


        <?=$mensaje?>
    </section>

</div>

</body>
</html>