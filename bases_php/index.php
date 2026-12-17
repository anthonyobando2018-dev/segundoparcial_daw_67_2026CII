<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi primer proyecto PHP</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <h1>Binvenido a mi sitio Web</h1>

    <?php
    //Ahora agrego codigo php_check_syntax
    $usuario = "Anthony";
    echo "<p>Hola, $usuario! Bienvenido a mi sitio web.</p>"
    ?>
    <p>Hola, <?= $usuario ?>! Bienvenido a mi sitio Web.</p>

    <button onclick="saludar()">Saludar</button>
    <script src="js/scripts.js"></script>
</body>

</html>