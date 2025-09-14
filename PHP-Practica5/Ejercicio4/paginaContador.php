<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contador</title>
</head>
<body>
    <?php
        include_once "contador.php";
    ?>

    <div>
        <h5>
            has visitado <?= $_SESSION["contador"] ?> paginas.
        </h5>

        <br>

        <a href="paginaContador.php">visita otra pagina</a>
    </div>
</body>
</html>