<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tienda Virtual</title>

    <link rel="stylesheet" href="css/estilos.css">

</head>

<body>

<?php include 'includes/header.php'; ?>

<section class="banner">

    <h2>Bienvenido a nuestra tienda</h2>

    <p>Compra de forma rápida y segura.</p>

    <a href="tienda.php" class="btn">Ver Productos</a>

</section>

<section class="productos">

    <h2>Productos Destacados</h2>

    <div class="cards">

        <div class="card">

            <img src="https://via.placeholder.com/200" alt="Producto">

            <h3>Audífonos Gamer</h3>

            <p>$35.00</p>

            <button>Comprar</button>

        </div>

        <div class="card">

            <img src="https://via.placeholder.com/200" alt="Producto">

            <h3>Teclado Mecánico</h3>

            <p>$65.00</p>

            <button>Comprar</button>

        </div>

        <div class="card">

            <img src="https://via.placeholder.com/200" alt="Producto">

            <h3>Mouse RGB</h3>

            <p>$25.00</p>

            <button>Comprar</button>

        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>