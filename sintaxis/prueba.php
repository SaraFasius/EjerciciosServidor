<?php

$n = rand(1, 20);
$num=64;

$numDecimal=64.345;
printf("valor decimal %d",$numDecimal);
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pruebas en PHP</title>
</head>
<body>
    <h1>El valor de n es
        <span style="color: green">
            <?php echo "$n"; ?>
            <?= $n?>

        </span>
    </h1>
    <?=$num?>
    <br>
    <?=$numDecimal?>

</body>

</html>