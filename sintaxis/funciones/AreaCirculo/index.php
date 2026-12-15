
<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);


require_once ("funciones.php");
$radio=rand(1,20);
$area=calcularArea($radio);
$area=number_format($area,2,'.','');
$longitud=calcularLongitud($radio);
$longitud=number_format($longitud,2,'.','');

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Área y longitud de un círculo</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<h1>Área y longitud de un círculo</h1>

<div class="box">
    <h2>Datos del círculo</h2>

    <div style="width: 120px;
                height: 120px;
                border-radius: 50%;
                background-color: #e3f2fd;
                border: 2px solid #007BFF;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 20px auto;">
        r = 6 cm
    </div>

    <p>Radio generado: <strong>6 cm</strong></p>
</div>

<div class="resultado">
    <h2>Resultados</h2>

    <p>
        Área:
        <strong><?=$area?> cm</strong>
    </p>

    <p>
        Longitud:
        <strong><?=$longitud?> cm</strong>
    </p>
</div>

<a href="index.php">Generar otro círculo</a>

</body>
</html>