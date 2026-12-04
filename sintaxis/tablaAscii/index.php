<?php
    for ($i = 33; $i <= 126; $i++) {
        $filas.=sprintf("<tr><td>%d</td><td>%c</td></tr>",$i,$i);

    }
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/styles.css">
    <title>Tabla ASCII</title>
</head>
<body>
    <table>
        <caption>Tabla ASCII</caption>
        <thead>
            <tr>
                <th>Número</th>
                <th>Carácter</th>
            </tr>
        </thead>
        <tbody>
            <?=$filas?>
        </tbody>
    </table>
</body>
</html>


