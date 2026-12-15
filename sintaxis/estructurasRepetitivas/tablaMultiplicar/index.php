
<?php
$tabla = rand(1,10);
$filas ="";

for ($n=0; $n <= 10; $n++) {
    $valor = $tabla*$n;
    $filas =$filas."<tr>
                <td>$tabla<td>
                <td>*</td>
                <td>$n</td>
                <td>=</td>
                <td>$valor</td>
                </tr>";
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
    <style>
        table{
            border: 1px solid black;
        }

    </style>
</head>
<body>
<h1>tabla del <?=$tabla?></h1>
<table >
    <?=$filas?>
</table>

</body>
</html>