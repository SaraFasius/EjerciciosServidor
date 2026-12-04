<?php
$hora = rand(0, 23);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saludo según la hora</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
</head>
    <body>
        <div class="container">
            <div class="box">
                <h2>Saludo según la hora del día</h2>
                <p>Hora generada: <?= $hora ?></p>
            </div>
            <div class="box">
                <h2>Resultado</h2>
                <hr>
                <?php if (($hora >= 6) && ($hora <= 11)): ?>
                    <h2>☀️ ¡Buenos días!</h2>
                    <p>Son las <?= $hora ?> de la mañana</p>
                    <p>Comenzamos el día</p>

                <?php elseif (($hora >= 12) && ($hora <= 19)): ?>
                    <h2>🌤️ ¡Buenas tardes!</h2>
                    <p>Son las <?= $hora ?> de la tarde</p>
                    <p>Disfrutamos de la tarde</p>

                <?php else: ?>
                    <h2>🌙 ¡Buenas noches!</h2>
                    <p>Son las <?= $hora ?> de la noche</p>
                    <p>Descansamos por la noche</p>
                <?php endif; ?>
            </div>
        </div>
    </body>
</html>