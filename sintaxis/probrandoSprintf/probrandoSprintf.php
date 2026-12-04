<?php

$dia=rand(1,31);
$mes=rand(1,12);
$year=rand(1970,2026);

$fechaLarga = sprintf("%02d-%02d-%d", $dia, $mes, $year);
$fechaCorta = sprintf("%d-%d-%02d", $dia, $mes, $year%100);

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
<p><b>Fecha larga:</b> <?= $fechaLarga?></p>
<p><b>Fecha corta:</b> <?=$fechaCorta?></p>

</body>
</html>
