<?php
/* CONTROLADOR */

// INPUT: Declaración e inicialización de variables
$a = 15;
$b = 4;


// PROCESS: Evaluar las expresiones aritméticas

// Calcular el resultado de cada operación
$suma = $a + $b;
$resta = $a - $b;
$multiplicacion = $a * $b;
$division = $a / $b;
$modulo = $a % $b;
$potencia = $a ** $b;

?>

<!-- VISTA: OUTPUT (Presentación de resultados) -->


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Laboratorio de expresiones</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h1>Laboratorio de expresiones en PHP</h1>

<div class="box">
    <h2>Operadores aritméticos</h2>

    <p>
        Valores iniciales:
        <strong>$a = 15, $b = 4</strong>
    </p>

    <div class="tabla">
        <table>
            <thead>
            <tr>
                <th>Operación</th>
                <th>Operador</th>
                <th>$a</th>
                <th>$b</th>
                <th>Expresión PHP</th>
                <th>Evaluación</th>
                <th>Resultado</th>
                <th>Tipo</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>Suma</td>
                <td>+</td>
                <td class="operando">15</td>
                <td class="operando">4</td>
                <td class="expresion">$a + $b</td>
                <td class="evaluacion">15 + 4</td>
                <td class="resultado">19</td>
                <td class="tipo">int</td>
            </tr>

            <tr>
                <td>Resta</td>
                <td>-</td>
                <td class="operando">15</td>
                <td class="operando">4</td>
                <td class="expresion">$a - $b</td>
                <td class="evaluacion">15 - 4</td>
                <td class="resultado">11</td>
                <td class="tipo">int</td>
            </tr>

            <tr>
                <td>Multiplicación</td>
                <td>*</td>
                <td class="operando">15</td>
                <td class="operando">4</td>
                <td class="expresion">$a * $b</td>
                <td class="evaluacion">15 * 4</td>
                <td class="resultado">60</td>
                <td class="tipo">int</td>
            </tr>

            <tr>
                <td>División</td>
                <td>/</td>
                <td class="operando">15</td>
                <td class="operando">4</td>
                <td class="expresion">$a / $b</td>
                <td class="evaluacion">15 / 4</td>
                <td class="resultado">3.75</td>
                <td class="tipo">float</td>
            </tr>

            <tr>
                <td>Módulo</td>
                <td>%</td>
                <td class="operando">15</td>
                <td class="operando">4</td>
                <td class="expresion">$a % $b</td>
                <td class="evaluacion">15 % 4</td>
                <td class="resultado">3</td>
                <td class="tipo">int</td>
            </tr>

            <tr>
                <td>Potencia</td>
                <td>**</td>
                <td class="operando">15</td>
                <td class="operando">4</td>
                <td class="expresion">$a ** $b</td>
                <td class="evaluacion">15 ** 4</td>
                <td class="resultado">50625</td>
                <td class="tipo">int</td>
            </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>