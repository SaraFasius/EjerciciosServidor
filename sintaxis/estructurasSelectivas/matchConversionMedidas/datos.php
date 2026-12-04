<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);

$medida = $_POST["medida"];
$unidad = $_POST["unidad"];
$mensaje = "";


if (is_numeric($medida)) {
    $conversion = match ($unidad) {
        "cm" => ($medida * 100)." centimetros",
        "km" => ($medida / 1000)." kilometros",
        "mm" => ($medida * 1000)." milimetros",
        default => null,
    };
    $mensaje = "La medida <b>$medida</b> es  $conversion <br><a href='index.html'>Volver al inicio</a>";
} else {
    $mensaje = "Error la medida <b>$medida</b> no es correcta. <a href='index.html'>Vuelve a introducir el valor</a>";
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
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
        <?= $mensaje ?>
    </section>

</div>


</body>
</html>