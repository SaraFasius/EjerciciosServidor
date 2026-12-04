
<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);

$cont=20;
$segundos=0.2;
$tiempo=0;
$color="";
$mensaje="";
while($cont>=0){
    $color=($cont%2===0)? "green": "red";
    $mensaje.= "<div class='numero' style='color: {$color}; animation-delay: {$tiempo}s;'>{$cont}</div>\n";
    $tiempo+=$segundos;
    $cont--;
}
$tiempo+=1.0;
$mensaje .= "<div class='numero' style='animation-delay:{$tiempo}s'>🚀¡Despegue!</div>\n";



?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 23_2 - Cuenta atrás</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .numero{
            opacity: 0;
            animation: aparecer 0.3s forwards;
        }
        @keyframes aparecer {
            to{opacity: 1;}
        }
    </style>
</head>
<body>

    <div class="box">
        <h2>Ejercicio 23_2: Cuenta atrás para el despegue</h2>
        <p>Muestra una cuenta atrás desde 20 hasta 0 utilizando while.</p>
    </div>

    <div class="resultado">
        <h2>Resultado</h2>
        <hr>
        <?=$mensaje?>
        </h2>
    </div>

</body>
</html>

