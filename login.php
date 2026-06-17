<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<?php include 'includes/header.php'; ?>

<div class="login-container">

    <div class="login-box">

        <h2>Iniciar Sesión</h2>

        <form action="#" method="post">

            <label>Correo Electrónico</label>
            <input type="email" name="correo" placeholder="Ingrese su correo">

            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Ingrese su contraseña">

            <button type="submit">Ingresar</button>

        </form>

        <p>
            ¿No tienes una cuenta?
            <a href="registro.php">Regístrate aquí</a>
        </p>

    </div>

</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>