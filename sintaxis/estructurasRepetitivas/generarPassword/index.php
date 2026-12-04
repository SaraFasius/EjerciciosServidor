<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$password="";
$caracteres_especiales=0;

//Obtengo 2 caracteres especiales requeridos para generar la password
for($n=0; $n<2; $n++) {
    $intervalo = rand(1, 4);
    $password .= match ($intervalo) {
        1 => chr(rand(33, 47)),
        2 => chr(rand(58, 64)),
        3 => chr(rand(91, 96)),
        4 => chr(rand(123, 126)),
    };
}
//Generamos un numero aleatorio entre 0-9 requeridos para generar la password
$password = chr(rand(48,57));
//Generamos letra aleatoria de la A-Z o a-z requeridos para generar la password
$password .= match(rand(1,2)){
    1 => chr(rand(65, 90)), //A-Z
    2=> chr(rand(97, 122)),//a-z
};

for ($n=0; $n<3; $n++) {
    $password .= chr(rand(33,127));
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
            <p>El enunciado: Puedes utilizar los códigos ASCII comprendidos entre el 33 y el 126, correspondientes a caracteres imprimibles (sin incluir el espacio).

                Dentro de ese intervalo encontrarás:

                Números: 0 a 9. (Códigos del 48 al 57)
                Letras mayúsculas: A a Z. (Códigos del 65 al 90)
                Letras minúsculas: a a z. (Códigos del 97 al 122)
                Símbolos: !, #, %, &, *, Este intervalo de códigos: (33-47 58-64 91-96 123-126)
            </p>
        </section>

        <section class="box">
            <h2>Resultado</h2>

            <p>Aquí el resultado</p>
            <?=$password?>
        </section>

    </div>

</body>
</html>