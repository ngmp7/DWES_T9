<?php

/**
 * Página de pruebas y navegación
 * Permite acceder a todas las funcionalidades de la aplicación
 */

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplicación Biblioteca - Página de Pruebas</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <div class="welcome-box">
            <h1>Aplicación Biblioteca</h1>
            <p>Página de pruebas y navegación</p>
        <nav>
            <a href="index.php">Inicio</a>
        </nav>
            <h1>Consumo de Servicios Web</h1>

            <div class="card">
                <h2>Usuarios desde API</h2>
                <p>Obtiene una lista de usuarios desde JSONPlaceholder, una API pública gratuita</p>
                <p><small>La API devuelve datos en JSON con información de usuarios de ejemplo</small></p>
                <a href="usuarios_api.php" style="margin-top: 10px; display: inline-block; padding: 10px 20px; background: #764ba2; color: white; text-decoration: none; border-radius: 5px;">Ver Usuarios desde API</a>
            </div>
        </div>

        <footer>
            <p>Tarea 9: Aplicaciones web híbridas</p>
        </footer>
    </div>
</body>
</html>
