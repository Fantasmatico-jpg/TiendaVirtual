<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | Tienda Virtual</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header>
    <div class="logo">
        <h1>Tienda Virtual</h1>
    </div>

    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="registro.php">Registrarse</a></li>
        </ul>
    </nav>
</header>

<div class="login-container">

    <div class="login-box">

        <h2>Iniciar Sesión</h2>

        <form action="#" method="post">

            <label>Correo electrónico</label>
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

</body>
</html>