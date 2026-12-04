<?php
//Variables a utilizar
$cuenta_corriente = $_POST["cuenta_corriente"];
$cuenta_ahorro = $_POST["cuenta_ahorro"];

$tipo_cuenta=$_POST['tipo_cuenta'];
//Ingreso o gasto
$movimiento=$_POST['saldo'];

if ($tipo_cuenta=="ahorro"){
    $saldo= &$cuenta_ahorro;
}else {
    $saldo = &$cuenta_corriente;
}
$saldo+=$movimiento;
var_dump($saldo);

$mensaje = "<h1>Saldo en cuenta corriente con un ingreso de 200 en $tipo_cuenta $cuenta_corriente</h1>";
$mensaje .= "<h1>Saldo en cuenta ahorro con un ingreso de 200 en $tipo_cuenta $cuenta_ahorro</h1>";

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
        <?=$mensaje?>
    </section>

</div>

</body>
</html>