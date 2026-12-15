<?php
require_once ("funciones/plantilla.php");
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css" />
    <!-- favicons -->
    <link rel="icon" href="img/logo.jpg" sizes="any" />
    <link rel="icon" type="image/png" sizes="16x16" href="img/logo.jpg" />
    <link rel="icon" type="image/png" sizes="32x32" href="img/logo.jpg" />
    <link rel="icon" type="image/png" sizes="48x48" href="img/logo.jpg" />
    <link rel="apple-touch-icon" sizes="180x180" href="img/logo.jpg" />
    <link
            rel="icon"
            type="image/png"
            sizes="192x192"
            href="img/logo.jpg"
    />
    <link
            rel="icon"
            type="image/png"
            sizes="512x512"
            href="img/logo.jpg"
    />
</head>
<!--HEADER-->
<?=getHeader()?>

<!--NAV-->
<?=getNav("clientes")?>

<main>
    <section class="ficha">
        <h2>Ficha del cliente</h2>

        <table class="table">
            <tr>
                <th>Concepto</th>
                <th>Datos del cliente</th>
            </tr>
            <tr>
                <td>Nombre</td>
                <td>Laura García López</td>
            </tr>
            <tr>
                <td>Correo electrónico</td>
                <td>laura@example.com</td>
            </tr>
            <tr>
                <td>Teléfono</td>
                <td>600 000 000</td>
            </tr>
            <tr>
                <td>Inmueble alquilado</td>
                <td>Ático luminoso centro Madrid</td>
            </tr>
        </table>
    </section>
</main>
<!-- FOOTER -->
<?=getFooter()?>

</html>
