<?php
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */
//Identificamos las variables
//Coeficientes de la ecuación

$a = rand(0, 100);
$b = rand(0, 100);
$c = rand(0, 100);
$discriminante=($b*$b)-(4*$a*$c);// Esta variable es para saber si son ecuaciones reales o complejas(situacion 3 y 4)

//Para mostrar resultados
$resultado1 = null;
$resultado2 = null;

//Para la vista
$tipoEcuacion = "";
$mostrarEcuacion = "{$a}x<sup>2</sup>+{$b}x+ $c=0";

//Situacion 1: Ecuación primer grado bx+c=0
//Situacion 2: Ecuacion inexistente c=0
//Situacion 3: Ecuacion de segundo grado numeros reales ax²+bx+c=0 con (b²-4ac) positivo
//Situacion 4: Ecuacion de segundo grado numeros complejos ax²+bx+c=0 con (b²-4ac) negativo

if ($a === 0) {
    if ($b === 0) {
        $tipoEcuacion = "Ecuación inexistente";
    } else {
        $tipoEcuacion = "Ecuación de primer grado";
        $resultado1 = -$c / $b;
    }
} else {
    //Situacion 3
    if($discriminante >= 0){
        $tipoEcuacion="Ecuación de segundo grado con números reales positivos";
        $resultado1 =sprintf("%.2f",(-$b+sqrt($discriminante))/2*$a);
        $resultado2=sprintf(".2f",(-$b-sqrt($discriminante))/2*$a);
    } else{
        //Sitiacion 4
        $tipoEcuacion="Ecuación de segundo grado con números complejos negativos";
        $parteReal=-$b/2*$a;
        $parteImaginaria= sqrt(-$discriminante)/2*$a;
        $resultado1=sprintf("%.2f + %.2f i",$parteReal,$parteImaginaria) ;
        $resultado2=sprintf("%.2f + %.2f i",$parteReal , $parteImaginaria);
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecuación de Segundo Grado</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
    <style>
        .mostrarEcuacion {
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">

    <section class="box">
        <h2>Enunciado</h2>
        <p>El enunciado:</p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
        <!--
            Aquí el resultado o parte de la vista
            Será html y php a veces solo visualizar variables
        -->
        <p class="mostrarEcuacion"><?= $mostrarEcuacion ?></p>
        <p><?= $tipoEcuacion ?></p>
        <p><?= $resultado1 ?></p>

    </section>
</div>
</body>
</html>
