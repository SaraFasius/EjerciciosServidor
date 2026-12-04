<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);

$num = null;
$tiradas = 0;
$imagenes="";

do {
    $num = rand(1, 6);
    $tiradas++;
    $imagenes .=  "<img src='img/dado_$num.png' alt='dado6' style='width: 1rem'>";
} while ($num != 6);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
    <style>
        body {
            text-align: center;
        }
    </style>
</head>
<body>
<h1>Lanzamiento de un dado</h1>
<img src="img/dado_6.png" alt="dadoSeis" style='width: 5rem'>
<p>¡Por fin un seis!</p>
<?=$imagenes?>
<p>Número de lanzamientos <?= $tiradas ?></p>
<a href="ejercicio34Dados.php">Volve a lanzar</a>

</body>
</html>

