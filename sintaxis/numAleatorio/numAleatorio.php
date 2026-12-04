<?php
//Numero aleatorio entre 33 y 127
//Muestro una tabla en HTML con los valores decimal %d , octal %o , binario %b, hexadecimal %x, caracter %c

$num=rand(33,127);

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        table{
            border: 1px solid black;
            border-collapse: collapse;
        }
        th{
            background-color: lightblue;
        }
        td{
            text-align: center;
        }
        th,td{
            border:1px solid black;
        }
    </style>
</head>
<body>

<table>
    <tr>
        <th>Valor decimal</th>
        <th>Valor octal</th>
        <th>Valor binario</th>
        <th>Valor hexadecimal</th>
        <th>Valor carácter</th>
    </tr>
    <tr>
        <td><?php printf(" %d",$num);?></td>
        <td><?php printf(" %o",$num);?></td>
        <td><?php printf(" %b",$num);?></td>
        <td><?php printf(" %x",$num);?></td>
        <td><?php printf(" %c",$num);?></td>
    </tr>

</table>

</body>
</html>
