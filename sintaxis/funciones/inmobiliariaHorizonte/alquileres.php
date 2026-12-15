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
<?=getNav("alquileres")?>
    <body>
        <main>
          <h2>Presupuesto de alquiler</h2>

          <p>Indica las condiciones del alquiler para calcular su importe.</p>

          <form class="form-detalle" action="presupuesto.php" method="post">
            <div class="form-group">
              <label class="form-label" for="precio">Precio mensual (€)</label>
              <input class="form-control" type="number"
                     id="precio" name="precio"
                     min="1" step="0.01" value="850" required>
            </div>

            <div class="form-group">
              <label class="form-label" for="meses">Número de meses</label>
              <input class="form-control" type="number"
                     id="meses" name="meses"
                     min="1" value="6" required>
            </div>

            <div class="form-group">
              <label class="form-label" for="fianza">Fianza</label>
              <select class="form-control" id="fianza" name="fianza">
                <option value="1">1 mensualidad</option>
                <option value="2">2 mensualidades</option>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label" for="limpieza">Servicio de limpieza</label>
              <select class="form-control" id="limpieza" name="limpieza">
                <option value="0">No</option>
                <option value="50.50">Sí (+50 €)</option>
              </select>
            </div>

            <div class="form-group">
              <button class="btn btn-submit" type="submit">
            Calcular presupuesto
        </button>
              <button class="btn btn-reset" type="reset">
            Restablecer
              </button>
            </div>

          </form>
        </main>
        <!-- Pie -->
    <?=getFooter()?>
    </body>
</html>
