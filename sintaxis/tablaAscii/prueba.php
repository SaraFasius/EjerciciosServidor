<?php
$htmlTablas = "";
$cont = 0;

for ($i = 33; $i < 127; $i++) {
    if ($cont % 10== 0) {
        $htmlTablas .= "    <table>\n";
        $htmlTablas .= "        <thead>\n";
        $htmlTablas .= "            <tr>\n";
        $htmlTablas .= "                <th>Número</th>\n";
        $htmlTablas .= "                <th>Carácter</th>\n";
        $htmlTablas .= "            </tr>\n";
        $htmlTablas .= "        </thead>\n";
        $htmlTablas .= "        <tbody>\n";
    }

    $htmlTablas .= sprintf("<tr><td>%d</td><td>%c</td></tr>\n", $i, $i);
    $cont++;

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
    <style>
        body {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ccc;
            padding: 5px 10px;
            text-align: center;
        }
    </style>
</head>
<body>
<?= $htmlTablas ?>
</body>
</html>