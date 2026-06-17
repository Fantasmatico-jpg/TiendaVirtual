<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro</title>

    <link rel="stylesheet" href="css/estilos.css">

</head>

<body>

<?php include 'includes/header.php'; ?>

<div class="login-container">

    <div class="login-box">

        <h2>Crear Cuenta</h2>

        <form action="#" method="post">

            <label>Nombre Completo</label>
            <input type="text" name="nombre" placeholder="Ingrese su nombre completo">

            <label>Correo Electrónico</label>
            <input type="email" name="correo" placeholder="Ingrese su correo">

            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Ingrese una contraseña">

            <label>Confirmar Contraseña</label>
            <input type="password" name="confirmar" placeholder="Repita la contraseña">

            <button type="submit">Registrarse</button>

        </form>

        <p>
            ¿Ya tienes una cuenta?
            <a href="login.php">Inicia sesión</a>
        </p>

    </div>

</div>

<?php include 'includes/footer.php'; ?>

</body>

</html>