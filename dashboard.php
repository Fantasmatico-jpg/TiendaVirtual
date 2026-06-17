<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<?php include 'includes/header.php'; ?>

<section class="dashboard">

    <h2>Panel de Usuario</h2>

    <div class="saldo">

        <h3>Saldo Disponible</h3>

        <h1>$500.00</h1>

    </div>

    <div class="opciones">

        <div class="opcion">
            <h3>🛒 Tienda</h3>
            <p>Compra tus productos favoritos.</p>
            <a href="tienda.php">Ir a la Tienda</a>
        </div>

        <div class="opcion">
            <h3>💸 Transferencias</h3>
            <p>Envía dinero a otros usuarios.</p>
            <a href="transferencias.php">Transferir</a>
        </div>

        <div class="opcion">
            <h3>🛍️ Carrito</h3>
            <p>Revisa tus productos seleccionados.</p>
            <a href="carrito.php">Ver Carrito</a>
        </div>

        <div class="opcion">
            <h3>📜 Historial</h3>
            <p>Consulta tus movimientos.</p>
            <a href="historial.php">Ver Historial</a>
        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>