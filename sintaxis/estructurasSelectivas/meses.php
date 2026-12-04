<?php
$mes = rand(1, 15);
$valido=true;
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
//HAcer que me dia mes y nombre en el mismo switch
$nombre="";
switch ($mes) {
    case 1:
        $nombre = "Enero";
    case 3:
        $nombre = $nombre==""? "Marzo": $nombre;
    case 5:
        $nombre = $nombre==""? "Mayo": $nombre;
    case 7:
        $nombre = $nombre==""? "Julio": $nombre;
    case 8:
        $nombre = $nombre==""? "Agosto": $nombre;
    case 10:
        $nombre = $nombre==""? "Octubre": $nombre;
    case 12:
        $nombre = $nombre==""? "Diciembre": $nombre;
        $mensajeDias =  31;
        break;
    case 4:
        $nombre = $nombre==""? "Abril": $nombre;
    case 6:
        $nombre = $nombre==""? "Junio": $nombre;
    case 9:
        $nombre = $nombre==""? "Septiembre": $nombre;
    case 11:
        $nombre = $nombre==""? "Noviembre": $nombre;
        $mensajeDias =  30;
        break;
    case 2:
        $nombre = $nombre==""? "Febrero": $nombre;
        $mensajeDias = "28 o 29";
        break;
    default:
        $valido=false;

}

if ($valido==false) {
    $mensaje="El mes $mes  $nombre  es incorrecto";
}else{
    $mensaje="El mes $mes $nombre  $mensajeDias  días";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio Switch Meses</title>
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

        <p><?= $mensaje?> </p>

    </section>

</div>

</body>
</html>