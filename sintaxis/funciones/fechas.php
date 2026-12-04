<?php
//Para definir el horario de la zona donde estamos
date_default_timezone_set('Europe/Madrid');
//Segundos transcurridos desde 1/1/1970 00:00
$time=time();
echo "<h1>Segundos transcurridos desde 1/1/1970 00:00 -> $time</h1>";
$fecha1=date("d-m-Y H:i:s",$time);

$fecha=date("d/m/Y");

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="refresh" content="1">
    <title>Document</title>
</head>
<body>
<?= "<b>Segundos transcurridos desde 01/01/1970 :</b> $time"?>
<br>
<br>
<?="<b>Los segundos pasados a la fecha completa: </b> $fecha"?>
<br>
<br>
<?="<b>Fecha con reloj corriendo: </b> $fecha1"?>
</body>
</html>
