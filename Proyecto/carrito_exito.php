<?php
// carrito_exito.php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>¡Compra Exitosa! - L'ARÔME</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,600;1,400&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; margin: 0; background-color: #f9f9f9; color: #333; text-align: center; }
        header { background-color: #f9f3f4; padding: 20px 50px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eaeaea; }
        .logo { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: bold; color: #c5a365; text-decoration: none; letter-spacing: 2px; }
        nav a { text-decoration: none; color: #333; margin-left: 20px; font-weight: bold; font-size: 14px; text-transform: uppercase; }
        nav a:hover { color: #c5a365; }

        .mensaje-exito { max-width: 600px; margin: 100px auto; background-color: #fff; padding: 50px; border: 1px solid #ccc; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .mensaje-exito h1 { font-family: 'Playfair Display', serif; color: #c5a365; font-size: 36px; margin-bottom: 20px; }
        .mensaje-exito p { font-size: 16px; color: #555; line-height: 1.6; margin-bottom: 30px; }
        
        .btn-inicio { display: inline-block; background-color: #333; color: white; border: none; padding: 12px 25px; font-weight: bold; text-decoration: none; font-size: 14px; text-transform: uppercase; }
        .btn-inicio:hover { background-color: #555; }

        footer { background-color: #333; color: #fff; text-align: center; padding: 20px; margin-top: 100px; font-size: 12px; position: fixed; bottom: 0; width: 100%; }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">L'ARÔME</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="productos.php">Productos</a>
            <a href="contacto.php">Contacto</a>
            <?php if (isset($_SESSION['idCliente'])) { ?>
                <a href="carrito.php">Ver carrito</a>
                <a href="salir.php">Salir</a>
            <?php } else { ?>
                <a href="login.php">Login</a>
            <?php } ?>
        </nav>
    </header>

    <div class="mensaje-exito">
        <h1>¡Gracias por tu compra!</h1>
        <p>Tu pedido ha sido finalizado con éxito.</p>
        <a href="index.php" class="btn-inicio">Volver al Inicio</a>
    </div>

    <footer>
        <p>Todos los derechos reservados 2026 | Términos y condiciones | Política de privacidad | Redes sociales</p>
    </footer>

</body>
</html>