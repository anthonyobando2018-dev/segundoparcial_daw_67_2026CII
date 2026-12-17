<?php
//Recicir datos con GET
$curso = $_GET["curso"] ?? "no definido";
//$GET["curso"] = "desarrollo_wen"
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Datos recibidos con GET</h1>
    <p>El curso seleccionado: </p>
    <strong><?= $curso ?></strong>

    <br><br>
    <a href="index.php">Volver a la pagina principal</a>
</body>

</html>