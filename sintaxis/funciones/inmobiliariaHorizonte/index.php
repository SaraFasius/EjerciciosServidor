<?php
require_once ("funciones/plantilla.php");
require_once ("funciones/utilidades.php");

/*Leer los valores del formulario*/
$tipoBuscado= $_POST["tipo"]?? "";
$precioMin= $_POST["precio_min"]?? "";
$precioMax= $_POST["precio_max"]?? "";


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
<body>
<!--HEADER-->
<?= getHeader()?>
<!--NAV-->
<?=getNav("index")?>

<main>
    <!-- Formulario -->
    <form action="index.php" method="post">
        <div class="form-group">
            <label class="form-label" for="tipo">Tipo</label>
            <select class="form-control" name="tipo" id="tipo">
                <option value="">Todos los inmuebles</option>
                <option value="alquiler">
                    Alquiler
                </option>
                <option value="venta">
                    Venta
                </option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label" for="precio-min">Precio min</label>
            <input type="number" id="precio-min" class="form-control"
                   name="precio_min" placeholder="Precio min"
                   min="0" value="" />
        </div>

        <div class="form-group">
            <label class="form-label" for="precio-max">Precio max</label>
            <input type="number" id="precio-max" class="form-control"
                   name="precio_max" placeholder="Precio max"
                   min="0" value="" />
        </div>

        <div class="form-group">
            <label class="form-label" for="habitaciones">Habitaciones</label>
            <select class="form-control" name="habitaciones" id="habitaciones">
                <option value="0">- Habitaciones -</option>
                <option value="1"
                >
                    1
                </option>
                <option value="2"
                >
                    2
                </option>
                <option value="3"
                >
                    3 o más
                </option>
            </select>
        </div>

        <!-- Filtro pendiente de implementar -->
        <div class="form-group">
            <label class="form-label" for="ciudad">Ciudad</label>
            <input id="ciudad" name="ciudad"
                   class="form-control" placeholder="Ciudad" />
        </div>

        <!-- Filtro pendiente de implementar -->
        <div class="form-group">
            <label class="form-label" for="metros">m<sup>2</sup></label>
            <input type="number" id="metros" name="metros"
                   class="form-control" placeholder="metros" />
        </div>

        <div class="form-group">
            <button class="btn btn-submit" type="submit">Buscar</button>
            <a class="btn btn-reset" href="index.php">Limpiar</a>
        </div>

    </form>

    <!-- Tabla de inmuebles -->
    <table class="table">

        <tr>
            <th>Foto</th>
            <th>Título</th>
            <th>Operación</th>
            <th>Ubicación</th>
            <th>Hab.</th>
            <th>Baños</th>
            <th>m<sup>2</sup></th>
        </tr>
        <!-- Ático -->
        <?php if(mostrarInmueble("venta",$tipoBuscado) && mostrarPrecio($precioMin,$precioMax,285_000)):?>
        <tr>
            <td class="img-container">
                <img src="img/atico.jpg" alt="Ático" class="img-fluid" />
                <span class="price">285.000 €</span>
            </td>
            <td>Ático luminoso centro</td>
            <td>Venta</td>
            <td>Madrid</td>
            <td>3</td>
            <td>2</td>
            <td>95</td>
        </tr>
        <?php endif;?>


        <!-- Chalet -->
        <?php if(mostrarInmueble("venta",$tipoBuscado)&& mostrarPrecio($precioMin,$precioMax,320_000)):?>
        <tr>
            <td class="img-container">
                <img src="img/chalet.jpg" alt="Chalet" class="img-fluid" />
                <span class="price">320.000 €</span>
            </td>
            <td>Chalet con jardín</td>
            <td>Venta</td>
            <td>Zaragoza</td>
            <td>4</td>
            <td>3</td>
            <td>180</td>
        </tr>
        <?php endif;?>


        <!-- Piso -->
        <?php if(mostrarInmueble("venta",$tipoBuscado)&& mostrarPrecio($precioMin,$precioMax,165_000)):?>
        <tr>
            <td class="img-container">
                <img src="img/piso.jpg" alt="Piso" class="img-fluid" />
                <span class="price">165.000 €</span>
            </td>
            <td>Piso céntrico reformado</td>
            <td>Venta</td>
            <td>Zaragoza</td>
            <td>2</td>
            <td>1</td>
            <td>75</td>
        </tr>
        <?php endif;?>

        <!-- Villa -->
        <?php if(mostrarInmueble("venta",$tipoBuscado)&& mostrarPrecio($precioMin,$precioMax,450_000)):?>
        <tr>
            <td class="img-container">
                <img src="img/villa.jpg" alt="Villa" class="img-fluid" />
                <span class="price">450.000 €</span>
            </td>
            <td>Villa con piscina privada</td>
            <td>Venta</td>
            <td>Valencia</td>
            <td>5</td>
            <td>3</td>
            <td>240</td>
        </tr>
        <?php endif;?>

        <!-- Estudio -->
        <?php if(mostrarInmueble("alquiler",$tipoBuscado)&& mostrarPrecio($precioMin,$precioMax,550)):?>
        <tr>
            <td class="img-container">
                <img src="img/estudio.jpg" alt="Estudio" class="img-fluid" />
                <span class="price">550 €/mes</span>
            </td>
            <td>Estudio moderno amueblado</td>
            <td>Alquiler</td>
            <td>Zaragoza</td>
            <td>1</td>
            <td>1</td>
            <td>35</td>
        </tr>
        <?php endif;?>


        <!-- Dúplex -->
        <?php if(mostrarInmueble("alquiler",$tipoBuscado) && mostrarPrecio($precioMin,$precioMax,1_200)):?>
        <tr>
            <td class="img-container">
                <img src="img/duplex.jpg" alt="Dúplex" class="img-fluid" />
                <span class="price">1.200 €/mes</span>
            </td>
            <td>Dúplex con terraza</td>
            <td>Alquiler</td>
            <td>Madrid</td>
            <td>3</td>
            <td>2</td>
            <td>110</td>
        </tr>
        <?php endif;?>


        <!-- Apartamento -->
        <?php if(mostrarInmueble("alquiler",$tipoBuscado)&& mostrarPrecio($precioMin,$precioMax,750)):?>
        <tr>
            <td class="img-container">
                <img src="img/apartamento.jpg" alt="Apartamento" class="img-fluid" />
                <span class="price">750 €/mes</span>
            </td>
            <td>Apartamento junto al mar</td>
            <td>Alquiler</td>
            <td>Valencia</td>
            <td>2</td>
            <td>1</td>
            <td>65</td>
        </tr>
        <?php endif;?>


        <!-- Casa rural -->
        <?php if(mostrarInmueble("venta",$tipoBuscado)&& mostrarPrecio($precioMin,$precioMax,195_000)):?>
        <tr>
            <td class="img-container">
                <img src="img/casa-rural.jpg" alt="Casa rural" class="img-fluid" />
                <span class="price">195.000 €</span>
            </td>
            <td>Casa rural con encanto</td>
            <td>Venta</td>
            <td>Huesca</td>
            <td>4</td>
            <td>2</td>
            <td>160</td>
        </tr>
        <?php endif;?>


        <!-- Adosado -->
        <?php if(mostrarInmueble("alquiler",$tipoBuscado)&& mostrarPrecio($precioMin,$precioMax,850)):?>
        <tr>
            <td class="img-container">
                <img src="img/adosado.jpg" alt="Adosado" class="img-fluid" />
                <span class="price">850 €/mes</span>
            </td>
            <td>Adosado familiar con jardín</td>
            <td>Alquiler</td>
            <td>Huesca</td>
            <td>3</td>
            <td>2</td>
            <td>125</td>
        </tr>
        <?php endif;?>
    </table>

</main>
<!--FOOTER-->
<?=getFooter()?>
</body>
</html>