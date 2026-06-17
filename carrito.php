<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<?php include 'includes/header.php'; ?>

<section class="carrito">

    <h2>Carrito de Compras</h2>

    <table class="tabla-carrito">

        <thead>

            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>

        </thead>

        <tbody>

            <tr>
                <td>Audífonos Gamer</td>
                <td>$35.00</td>
                <td>1</td>
                <td>$35.00</td>
            </tr>

            <tr>
                <td>Mouse RGB</td>
                <td>$25.00</td>
                <td>2</td>
                <td>$50.00</td>
            </tr>

        </tbody>

    </table>

    <div class="resumen-compra">

        <h3>Total a pagar</h3>

        <h1>$85.00</h1>

        <button>Finalizar Compra</button>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>