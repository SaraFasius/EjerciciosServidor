<?php

$numero_cajas=$_POST["numero_cajas"];
function abrirCajas(int $numero_cajas, int $delay=0):string{
    $mensaje="";
    if($numero_cajas<=0){
        return <<<HTML
                <div class='mensaje regalo'
                     style='animation-delay: {$delay}s'>
                    🎁 ¡Regalo encontrado!
                </div>
                HTML;
    }
    $mensaje= <<<HTML
                <div class='mensaje'
                  style='animation-delay: {$delay}s'>
                 📦 ¡Abriendo caja $numero_cajas!
                </div>
                HTML;

    return $mensaje.abrirCajas($numero_cajas-1,$delay+1);
}
?>

<!-- Output -->

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cajas sorpresa</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
</head>
<body>

<div class="box">
    <h2>📦 Cajas sorpresa</h2>
<?=abrirCajas($numero_cajas,0);?>
    <hr>

    <a href="index.php">Volver</a>
</div>

</body>
</html>

