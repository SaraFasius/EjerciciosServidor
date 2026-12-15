
<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);

$num1=rand(1,49);
$num2=null;
$num3=null;
$num4=null;
$num5=null;
$num6=null;
$mensaje="";
$valor="";
const CANTIDAD_MAX=6;
do {
    $num2=rand(1,49);
}while($num1===$num2 );
do {
    $num3=rand(1,49);
}while($num3===$num2 || $num3===$num1 );
do{
    $num4=rand(1,49);
}while($num4===$num3  || $num4===$num2  || $num4===$num1 );
do{
    $num5=rand(1,49);
}while($num5===$num4  || $num5===$num3  || $num5===$num2  || $num5===$num1 );
do{
    $num6=rand(1,49);
}while($num6===$num5  || $num6===$num4  || $num6===$num3  || $num6===$num2  || $num6===$num1 );

//Mostramos los 6 números
for ($i = 1; $i <= CANTIDAD_MAX; $i++) {
    $valor= ${"num".$i};
    $mensaje.= "<p class='bonoloto'>$valor</p>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio Bonoloto</title>
    <link rel="stylesheet" href="../../../css/style.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <section class="box">
            <h2>Enunciado</h2>
            <p>El enunciado: Genera cinco números aleatorios entre 1 y 49.
                Los números no pueden repetirse.
                Utiliza estructuras do...while.
                No utilices arrays. </p>
        </section>
        <section class="box">
            <h2>Resultado</h2>
            <p>Aquí el resultado</p>
            <p>Con un FOR mostrado por pantalla</p>
            <?=$mensaje?>
            <br>
            <p>Mostrando cada numero en una &lt;p&gt;</p>
            <p class="bonoloto"><?=$num1?></p>
            <p class="bonoloto"><?=$num2?></p>
            <p class="bonoloto"><?=$num3?></p>
            <p class="bonoloto"><?=$num4?></p>
            <p class="bonoloto"><?=$num5?></p>
            <p class="bonoloto"><?=$num6?></p>
        </section>
    </div>
</body>
</html>