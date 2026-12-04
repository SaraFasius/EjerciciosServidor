
<?php
//Para visualizar los errores
ini_set('display_errors', 1);
error_reporting(E_ALL);

$num1 = $_POST["num1"];
$num2 = $_POST["num2"];
$resultado=null;
$mensaje="";
$operador = $_POST["operador"];

if(is_numeric($num1) && is_numeric($num2)){
    $resultado=match($operador){
        "+"=>$num1+$num2,
        "-"=>$num1-$num2,
        "*"=>$num1*$num2,
        "/"=>$num2!=0? $num1/$num2 : "No se puede dividir entre 0",
    };
    $mensaje="El numero  $num1 $operador $num2 = $resultado <br> <a href='index.html'>Volver a Inicio</a>" ;

}elseif(!is_numeric($num1)){
    $mensaje="Error el valor <b>$num1</b> no es correcto. <a href='index.html'>Vuelve a introducir un dato que sea correcto</a>";
    }else{
    $mensaje="Error el valor <b>$num2</b> no es correcto. <a href='index.html'>Vuelve a introducir un dato que sea correcto</a>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="../../../css/style.css">
</head>
<body>
    <div class="container">
        <section class="box">
            <h2>Enunciado</h2>
            <p>El enunciado: Usando el match y un formulario simple, realiza una calculadora con las operaciones básica. Filtramos los datos para que siempre sean numeros</p>
        </section>
        <section class="box">
            <h2>Resultado</h2>
            <p>Aquí el resultado</p>
        <?=$mensaje?>
        </section>
    </div>
</body>
</html>