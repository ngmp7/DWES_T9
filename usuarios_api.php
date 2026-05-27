<?php

$url = "https://jsonplaceholder.typicode.com/users";

$respuesta = file_get_contents($url);

$usuarios = json_decode($respuesta, true);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios API</title>

    <style>
        body{
            font-family: Arial;
            background:#f2f2f2;
            padding:20px;
        }

        .card{
            background:white;
            padding:15px;
            margin-bottom:10px;
            border-radius:10px;
        }
    </style>
</head>
<body>

<h1>Usuarios obtenidos desde API</h1>

<?php foreach($usuarios as $usuario){ ?>

<div class="card">

    <h2><?php echo $usuario['name']; ?></h2>

    <p>Email: <?php echo $usuario['email']; ?></p>

    <p>Ciudad: <?php echo $usuario['address']['city']; ?></p>

</div>

<?php } ?>

</body>
</html>
