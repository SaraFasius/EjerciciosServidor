
<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);
 $dado=null;
 $numero_tiradas=0;
 $tirada=null;

 $dado=rand(1,6);

 do{
     $tirada=rand(1,6);
     $numero_tiradas++;
 }while($tirada!=$dado);

 $mensaje="He tirado $numero_tiradas veces para obtener el $dado";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
    <style>
        img{
            width: 1rem;
        }
    </style>
</head>
<body>

<div class="container">

    <section class="box">
        <h2>Enunciado</h2>
        <p>El enunciado: </p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
    <?=$mensaje?>
        <img src="img/dado_<?=$dado?>.png" alt="dado">
    </section>

</div>

</body>
</html>