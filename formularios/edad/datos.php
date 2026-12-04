<?php
$nombre = $_POST["name"];
$age = $_POST["age"];
$mensaje = $_POST["message"];

switch (true){
    case $age<=2:
        $mensaje="bebé";
        break;
    case $age<=10:
        $mensaje="niñez";
        break;
    case $age<=17:
        $mensaje="adolescente";
        break;
    case $age<=25:
        $mensaje="juventud";
        break;
    case $age<=59:
    $mensaje="adultez";
    break;
    case $age<=80:
        $mensaje="experimentado";
        break;
    case $age>80:
        $mensaje="disfrutando de la vida";
        break;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <p><?= $nombre ?> tienes <?=$age?> años eres <?= $mensaje ?></p>
    <a href="index.html">Volver</a>
</body>
</html>
