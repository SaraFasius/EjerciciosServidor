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
<?=getNav("pagos")?>
    <main>
        <section class="ficha">      <h2>Resumen de pagos</h2>

            <p>Cliente: Laura García López</p>

            <table class="table">
                <tr>
                    <th>Concepto</th>
                    <th>Importe</th>
                </tr>
                <tr>
                    <td>Importe mensual</td>
                    <td>850,00 €</td>
                </tr>
                <tr>
                    <td>Importe contratado</td>
                    <td>5.100,00 €</td>
                </tr>
                <tr>
                    <td>Importe abonado</td>
                    <td>3.400,00 €</td>
                </tr>
                <tr class="total">
                    <td>Importe pendiente</td>
                    <td>1.700,00 €</td>
                </tr>
            </table>
        </section>
    </main>
<!--FOOTER-->
<?=getFooter()?>
</body>

</html>

