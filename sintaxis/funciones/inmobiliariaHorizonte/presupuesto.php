<?php
require_once("funciones/plantilla.php");
require_once("funciones/utilidades.php");

//Leer los datos del formulario
//Adaptamos los valores a lo esperado
$precio = (float)$_POST['precio'];
$meses = (int)$_POST['meses'];
$fianza = (float)$_POST['fianza'];
$limpieza = (float)$_POST['limpieza'];

$alquiler = calcularAlquiler($meses, $precio);
$fianza= calcularFianza($fianza, $precio);
$total =  calcularPresupuesto($alquiler,$fianza, $limpieza);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Presupuesto</title>
    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css" />
    <!-- favicons -->
</head>
<body>
<?=getHeader()?>

<main>
    <section class="presupuesto-resultado">
        <h2>Presupuesto de alquiler</h2>
        <table class="ficha">
            <tr>
                <th>Concepto</th>
                <th>Importe</th>
            </tr>
            <tr>
                <td>Precio mensual</td>
                <td><?=$precio?> €</td>
            </tr>
            <tr>
                <td>Duración del alquiler</td>
                <td><?=$meses?> meses</td>
            </tr>
            <tr>
                <td>Importe del alquiler</td>
                <td><?=$alquiler?> €</td>
            </tr>
            <tr>
                <td>Fianza</td>
                <td><?=$fianza?> €</td>
            </tr>
            <tr>
                <td>Servicio de limpieza</td>
                <td><?=$limpieza?> €</td>
            </tr>
            <tr class="total">
                <td>Total previsto</td>
                <td><?=$total?> €</td>
            </tr>
        </table>

        <p>
            La fianza es reembolsable.
            Este documento es un presupuesto orientativo.
        </p>

        <div class="presupuesto-acciones">
            <a class="btn btn-submit" href="alquileres.php">
                Nuevo presupuesto
            </a>
            <button class="btn btn-imprimir" type="button"
                    onclick="window.print()">
                Imprimir / PDF
            </button>
        </div>
    </section>
</main>
<!--Footer-->
<?=getFooter()?>
</body>
</html>