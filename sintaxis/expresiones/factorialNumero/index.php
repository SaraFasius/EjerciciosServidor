
<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);

$num = rand(0,10);
$factorial = 1;
$resultado=null;
$mensaje="";

if($num!=0){
    for ($i =1; $i <= $num; $i++) {
        $factorial*= $i;
        $resultado.=($i === 1 ? "" : " x ") . $i;
    }
}
$mensaje.="El factorial de $num es $factorial";
$mensaje= "{$num}!= {$resultado} = {$factorial}";


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
</head>
<body>

<div class="container">

    <section class="box">
        <h2>Enunciado</h2>
        <p>El enunciado: Realiza un programa PHP que genere un número aleatorio entre 1 y 10 y calcule su factorial.

            El factorial de un número es el producto de todos los números naturales comprendidos entre 1 y dicho número.

            Por ejemplo:

            Utiliza una estructura repetitiva y el operador de asignación compuesta *= para calcular el factorial.

            Muestra el número generado y el resultado obtenido.

        </p>
    </section>

    <section class="box">
        <h2>Resultado</h2>
        <p>Aquí el resultado</p>
        <p><?=$mensaje?></p>

    </section>

</div>

</body>
</html>