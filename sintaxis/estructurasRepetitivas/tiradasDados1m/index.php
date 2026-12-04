
<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);
$cont1 =0;
$cont2 =0;
$cont3 = 0;
$cont4 = 0;
$cont5 = 0;
$cont6 = 0;
$tirada=null;
$porcentaje1=0;
$porcentaje2=0;
$porcentaje3=0;
$porcentaje4=0;
$porcentaje5=0;
$porcentaje6=0;
$filas="";

for($i = 0; $i < 1_000_000; $i++){
    $tirada=rand(1,6);
    match ($tirada){
        1=> $cont1++,
        2=> $cont2++,
        3=> $cont3++,
        4=> $cont4++,
        5=> $cont5++,
        6=> $cont6++,
    };
}

for ($n=1; $n<=6; $n++){
    $cont = ${"cont".$n};

    $porcentaje =sprintf("%.2f",($cont/1_000_000)*100)."%";
    $filas.=" <tr>
                        <td>$n</td>
                        <td>$cont</td>
                        <td>$porcentaje</td>
                    </tr>";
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
                <p>El enunciado:Realiza una simulación del lanzamiento de un dado de seis caras 100.000 veces.

                    El objetivo es comprobar cuántas veces aparece cada resultado.

                    Requisitos:

                    Utiliza un bucle for para realizar los 100.000 lanzamientos.
                    Genera un número aleatorio entre 1 y 6 en cada iteración.
                    Cuenta cuántas veces aparece cada cara del dado.
                    Muestra una tabla HTML con:
                    Número del dado.
                    Cantidad de apariciones.
                    Porcentaje respecto al total de lanzamientos.
                </p>
            </section>
            <section class="box">
                <h2>Resultado</h2>
                <p>Aquí el resultado</p>
                <table>
                    <tr>
                        <td><strong>Número de dado</strong></td>
                        <td><strong>Cantidad de apariciones</strong></td>
                        <td><strong>Porcentaje respecto al total de lanzamientos</strong></td>
                    </tr>
                    <?=$filas?>
                </table>
            </section>
        </div>
    </body>
</html>
