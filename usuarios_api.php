<?php

/**
 * Página de consumo de API de Usuarios
 * Obtiene usuarios desde JSONPlaceholder y los muestra en tarjetas
 */

require_once 'api_utils.php';

// URL del servicio web
$url = "https://jsonplaceholder.typicode.com/users";

// Obtener datos de la API
$usuarios = obtenerDatos($url);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios desde API</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Usuarios desde API</h1>
            <p>Datos obtenidos desde JSONPlaceholder</p>
        </header>

        <nav>
            <a href="index.php">Inicio</a>
            <a href="test_page.php">← Atrás</a>
        </nav>

        <div class="content">
            <?php if ($usuarios && is_array($usuarios)) { ?>
                <?php foreach($usuarios as $usuario) { ?>
                    <div class="card">
                        <h2><?php echo htmlspecialchars($usuario['name']); ?></h2>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
                        <p><strong>Usuario:</strong> <?php echo htmlspecialchars($usuario['username']); ?></p>
                        <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($usuario['phone']); ?></p>
                        <p><strong>Ciudad:</strong> <?php echo htmlspecialchars(formatearCiudad($usuario['address']['city'])); ?></p>
                        <p><strong>Empresa:</strong> <?php echo htmlspecialchars(formatearEmpresa($usuario['company']['name'])); ?></p>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="card">
                    <p>Error al cargar los datos de la API</p>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
