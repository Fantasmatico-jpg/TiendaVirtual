<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Recargar Saldo</title>

    <link rel="stylesheet" href="css/estilos.css">

</head>

<body>

<?php include 'includes/header.php'; ?>

<section class="recarga">

    <div class="recarga-box">

        <h2>Recargar Saldo</h2>

        <form action="#" method="post">

            <label>Monto a recargar</label>

            <input type="number" name="monto" placeholder="$0.00" required>

            <label>Método de pago</label>

            <select name="metodo">

                <option>Tarjeta de Crédito</option>

                <option>Tarjeta de Débito</option>

                <option>Transferencia Bancaria</option>

                <option>PayPal</option>

            </select>

            <button type="submit">Recargar Saldo</button>

        </form>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>