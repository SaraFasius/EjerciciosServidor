<?php
$mes = 2;
$year=rand(1900,2026);
$mensajeMes = "";
$mensajeDias = "";
switch ($mes) {
    case 1:
        $mensajeMes = "Enero";
        break;
    case 2:
        $mensajeMes = "Febrero";
        break;
    case 3:
        $mensajeMes = "Marzo";
        break;
    case 4:
        $mensajeMes = "Abril";
        break;
    case 5:
        $mensajeMes = "Mayo";
        break;
    case 6:
        $mensajeMes = "Junio";
        break;
    case 7:
        $mensajeMes = "Julio";
        break;
    case 8:
        $mensajeMes = "Agosto";
        break;
    case 9:
        $mensajeMes = "Septiembre";
        break;
    case 10:
        $mensajeMes = "Octubre";
        break;
    case 11:
        $mensajeMes = "Noviembre";
        break;
    case 12:
        $mensajeMes = "Diciembre";
        break;
    default:
        $mensajeMes = "Mes incorrecto (valor válido del 1 al 12)";


}
switch ($mes) {
    case 1:
    case 3:
    case 5:
    case 7:
    case 8:
    case 10:
    case 12:
        $mensajeDias = "Tiene 31 días";
        break;
    case 4:
    case 6:
    case 9:
    case 11:
        $mensajeDias = "Tiene 30 días";
        break;
    case 2:
        if(($year%4===0) && ($year%100!==0 || $year%400===0)){
            $mensajeDias = "Tiene 29 días (el año $year es bisiesto) ";
        }else{
            $mensajeDias="Tiene 28 días (el año $year no es bisiesto)";
        }
        break;
    default:
        $mensajeDias = "No tiene días";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio Mes y Año Bisiesto o no</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
</head>
<body>

<div class="container">

    <section class="box">
        <h2>Enunciado</h2>
        <p>El enunciado: El nombre de mes contendrá. Su valor en texto si es un mes correcto (enero,frebero,...). Si el
            valor es incorrecto pondrá "Mes incorrecto" (0,13,14,15) </p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>El valor de <?= $mes ?> => <?=$mensajeMes?> => <?=$mensajeDias?></p>
    </section>

</div>

</body>
</html>