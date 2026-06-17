<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Movimientos</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<?php include 'includes/header.php'; ?>

<section class="historial-container">

    <h2>Historial de Movimientos</h2>

    <table class="historial-tabla">

        <thead>

            <tr>
                <th>Fecha</th>
                <th>Tipo</th>
                <th>Descripción</th>
                <th>Monto</th>
                <th>Estado</th>
            </tr>

        </thead>

        <tbody>

            <tr>
                <td>16/06/2026</td>
                <td>Compra</td>
                <td>Audífonos Gamer</td>
                <td>-$35.00</td>
                <td>✅ Completado</td>
            </tr>

            <tr>
                <td>15/06/2026</td>
                <td>Transferencia</td>
                <td>Enviado a Juan Pérez</td>
                <td>-$50.00</td>
                <td>✅ Completado</td>
            </tr>

            <tr>
                <td>14/06/2026</td>
                <td>Depósito</td>
                <td>Recarga de saldo</td>
                <td>+$100.00</td>
                <td>✅ Completado</td>
            </tr>

        </tbody>

    </table>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>