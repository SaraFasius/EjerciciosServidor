
<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);
$mensaje="";
$num=null;
$numSecreto=rand(1,100);//Número que tengo que adivinar
$intentos=0; //Intentos realizados
$comparacion="";//Para asignar el mensaje si es mayor, menor o igual

$acertado=false; //Para controlar cuando acierta y mostrar otro mensaje
$mensajeAdivinado=""; //Mensaje que mostramos en cada intento
$numMin=1; //Valor minimo
$numMax=100; //Valor maximo
const INTENTOS_MAX=7; //intentos maximos para poder descifrar el numero


//while(!$acertado && $intentos<INTENTOS_MAX)
    while(($num!=$numSecreto) && ($intentos<INTENTOS_MAX)){
    $num=rand($numMin,$numMax);
    $intentos++;

    switch (true){
        case ($num<$numSecreto):
            $numMin=$num+1;
            $comparacion= " mayor<br>";
            break;
        case ($num>$numSecreto):
            $numMax=$num-1;
            $comparacion= "menor <br>";
            break;
        default:
            $comparacion= "<strong>¡Has adivinado el número!</strong> <br>";
            //$acertado=true;
    }
    $mensaje.= "Intento $intentos : <strong>$num</strong>  -- Es mayor $comparacion <br>";
}

//if ($acertado===false)
if($numSecreto==$num){
    $mensaje.="<h1>Has ganado en $intentos</h1>";

    //$mensajeAdivinado= "Se han agotado los " . INTENTOS_MAX . " intentos. El número secreto era <strong>$numSecreto</strong>.";
}else{
    $mensaje.="<h1>Has perdido. Has superado el máximo de intentos</h1>";
}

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
        <p>El enunciado: Crea un programa PHP que simule un juego en el que el ordenador intenta adivinar un número secreto.

            Requisitos:

            Genera un número secreto aleatorio entre 1 y 100.
            Genera intentos aleatorios entre 1 y 100 hasta acertar el número.
            Utiliza obligatoriamente un bucle while.
            Muestra cada intento e indica si el número generado es mayor o menor que el número secreto.
            Cuenta cuántos intentos han sido necesarios.
            Cuando acierte, muestra un mensaje de felicitación.
            Ampliación: modifica el programa para que el ordenador no repita números que ya sabe que son demasiado grandes o demasiado pequeños. Puedes hacerlo manteniendo dos variables que representen los límites inferior y superior. </p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p><?=$mensaje?></p>
        <p><?=$mensajeAdivinado?></p>

    </section>

</div>

</body>
</html>
