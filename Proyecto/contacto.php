<?php
// contacto.php
session_start();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto - L'ARÔME</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,600;1,400&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Montserrat', sans-serif; margin: 0; background-color: #fff; color: #333; }
        

        header { background-color: #f9f3f4; padding: 20px 50px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eaeaea; }
        .logo { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: bold; color: #c5a365; text-decoration: none; letter-spacing: 2px; }
        nav a { text-decoration: none; color: #333; margin-left: 20px; font-weight: bold; font-size: 14px; text-transform: uppercase; }
        nav a:hover { color: #c5a365; }


        .contenedor-contacto { max-width: 600px; margin: 50px auto; padding: 30px; border: 1px solid #eee; background-color: #fcfcfc; }
        .contenedor-contacto h2 { font-family: 'Playfair Display', serif; color: #222; text-align: center; margin-bottom: 30px; font-size: 28px; }
        
        .fila { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        input[type="text"], input[type="email"], textarea { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ccc; 
            box-sizing: border-box; 
            font-family: 'Montserrat', sans-serif;
        }
        
        .btn-enviar { 
            background-color: #c5a365; 
            color: white; 
            border: none; 
            padding: 12px 20px; 
            cursor: pointer; 
            font-weight: bold; 
            width: 100%;
            font-size: 16px;
            text-transform: uppercase;
        }
        .btn-enviar:hover { background-color: #a8884d; }

        .mensaje-exito { background-color: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; margin-bottom: 20px; text-align: center; display: none; }
        .mensaje-error { background-color: #f8d7da; color: #721c24; padding: 15px; border: 1px solid #f5c6cb; margin-bottom: 20px; text-align: center; display: none; }

        footer { background-color: #333; color: #fff; text-align: center; padding: 20px; margin-top: 40px; font-size: 12px; }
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
                <a href="#">Login</a>
            <?php } ?>
        </nav>
    </header>

    <div class="contenedor-contacto">
        <h2>Contáctanos</h2>
        
        <?php if(isset($_GET['status']) && $_GET['status'] == 'ok') { ?>
            <div class="mensaje-exito" style="display:block;">¡Tu mensaje ha sido enviado con éxito! Nos pondremos en contacto pronto.</div>
        <?php } else if(isset($_GET['status']) && $_GET['status'] == 'error') { ?>
            <div class="mensaje-error" style="display:block;">Faltan campos por llenar o hubo un error al enviar.</div>
        <?php } ?>

        <form action="contacto_envia.php" method="POST">
            <div class="fila">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            
            <div class="fila">
                <label>Correo Electrónico:</label>
                <input type="email" name="correo" required>
            </div>
            
            <div class="fila">
                <label>Asunto:</label>
                <input type="text" name="asunto" required>
            </div>

            <div class="fila">
                <label>Mensaje:</label>
                <textarea name="mensaje" rows="5" required></textarea>
            </div>

            <button type="submit" class="btn-enviar">Enviar Mensaje</button>
        </form>
    </div>

    <footer>
        <p>Todos los derechos reservados 2026 | Términos y condiciones | Política de privacidad | Redes sociales</p>
    </footer>

</body>
</html>