<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transferencias</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<?php include 'includes/header.php'; ?>

<section class="transferencia">

    <div class="transferencia-box">

        <h2>Transferir Dinero</h2>

        <form action="#" method="post">

            <label>Correo del destinatario</label>
            <input type="email" name="correo" placeholder="ejemplo@correo.com" required>

            <label>Monto</label>
            <input type="number" name="monto" placeholder="$0.00" required>

            <label>Motivo</label>
            <textarea name="descripcion" placeholder="Escribe un motivo (opcional)"></textarea>

            <button type="submit">Enviar Transferencia</button>

        </form>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>