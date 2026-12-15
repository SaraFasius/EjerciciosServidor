
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cajas sorpresa</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
</head>
<body>

    <div class="box">
        <h2>📦 Cajas sorpresa</h2>

        <form action="cajas.php" method="post">
            <label for="numero_cajas">Número de cajas:</label>

            <input type="number"
                   id="numero_cajas"
                   name="numero_cajas"
                   min="1"
                   max="20"
                   value="5"
                   required>

            <input type="submit" value="Abrir cajas">
        </form>
    </div>
    <hr>
    <a href="index.php">Volver</a>
</body>
</html>