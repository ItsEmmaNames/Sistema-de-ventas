<?php
// Proyecto/index.php


session_start();


require "administrador/funciones/conecta.php";
$con = conecta();


$sql_promo = "SELECT * FROM promociones WHERE eliminado = 0 ORDER BY RAND() LIMIT 1";
$res_promo = $con->query($sql_promo);
$promocion = $res_promo->fetch_array(); //para poder sacar las promociones al azar


$sql_prod = "SELECT * FROM productos WHERE eliminado = 0 ORDER BY RAND() LIMIT 6";
$res_prod = $con->query($sql_prod); //para poder sacar los productos al azar
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>L'Arôme Parfumerie</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,600;1,400&display=swap" rel="stylesheet">

    <script src="administrador/JS/jquery-3.3.1.min.js"></script>

    <script>
    function agregarAlCarrito(id_producto) {
    
    var cantidad = $("#cant_" + id_producto).val();

    if (cantidad > 0) {
        $.ajax({
            url: 'carrito_agrega.php',
            type: 'POST',
            dataType: 'text',
            data: { id_producto: id_producto, cantidad: cantidad },
            success: function(res) {
                if ($.trim(res) == "1") {
                    
                    $("#mensaje_carrito").html("Producto agregado con éxito.").fadeIn().delay(3000).fadeOut();
                } else {
                    $("#mensaje_carrito").html("Error al agregar.").css("background-color", "#f8d7da").fadeIn().delay(3000).fadeOut();
                }
            }
        });
    }
}
</script>

<style>

#mensaje_carrito {
    display: none; position: fixed; bottom: 20px; right: 20px; 
    background-color: #d4edda; color: #155724; padding: 15px 25px; 
    border-radius: 5px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
    font-weight: bold; font-family: sans-serif; z-index: 1000;
}
</style>

    <style>
        /* Plantilla CSS para aplicarla al proyecto (no es diseño mio) */
        body {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            background-color: #ffffff;
            color: #333333;
        }

        /* HEADER */
        header {
            background-color: #f9f3f4; /* Rosa nude muy suave */
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eaeaea;
        }
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 600;
            color: #c5a365; /* Tono dorado */
            text-decoration: none;
            letter-spacing: 2px;
        }
        nav a {
            text-decoration: none;
            color: #333;
            margin-left: 25px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            transition: color 0.3s;
        }
        nav a:hover { color: #c5a365; }

        /*  BANNER DE PROMOCIÓN  */
        .banner {
            width: 100%;
            height: 400px;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            border-bottom: 2px solid #c5a365;
        }
        .banner img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Hace que la imagen llene el espacio sin deformarse */
        }

        /*  CATÁLOGO DE PRODUCTOS  */
        .seccion-titulo {
            font-family: 'Playfair Display', serif;
            text-align: center;
            font-size: 32px;
            margin: 50px 0 30px 0;
            color: #222;
        }
        .reticula-productos {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            padding: 0 50px 50px 50px;
        }
        .tarjeta-producto {
            width: 250px;
            text-align: center;
            padding: 20px;
            border: 1px solid #f0f0f0;
            transition: box-shadow 0.3s;
        }
        .tarjeta-producto:hover {
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .tarjeta-producto img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            margin-bottom: 15px;
        }
        .tarjeta-producto h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            margin: 10px 0;
        }
        .tarjeta-producto .precio {
            color: #c5a365;
            font-weight: 600;
            font-size: 18px;
            margin-bottom: 15px;
        }

        /* FOOTER  */
        footer {
            background-color: #222;
            color: #fff;
            text-align: center;
            padding: 30px;
            font-size: 13px;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">L'ARÔME</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="productos.php">Productos</a>
            <a href="contacto.php">Contacto</a>
            
            <?php 
            
            if (isset($_SESSION['idCliente'])) { 
            ?>
                <a href="carrito.php">Ver carrito</a>
                <a href="#">Bienvenido <?php echo $_SESSION['nombreCliente']; ?></a>
                <a href="salir.php">Salir</a>
            <?php 
            } else { 
            ?>
                <a href="login.php">Login</a>
            <?php 
            } 
            ?>
        </nav>
    </header>

    <section class="banner">
        <?php if($promocion) { ?>
            <img src="administrador/Imagenes/<?php echo $promocion['archivo']; ?>" alt="Promoción Especial">
        <?php } else { ?>
            <h2>No hay promociones activas</h2>
        <?php } ?>
    </section>

    <h2 class="seccion-titulo">Nuestra Selección</h2>
    
<section class="reticula-productos">
    <?php while($prod = $res_prod->fetch_array()) { ?>
        <div class="tarjeta-producto">
            <a href="producto_detalle.php?id=<?php echo $prod['id']; ?>" style="text-decoration: none; color: inherit;">
                <img src="administrador/Imagenes/<?php echo $prod['archivo']; ?>" alt="Perfume">
                <h3><?php echo $prod['nombre']; ?></h3>
            </a>
            
            <div class="precio">$<?php echo number_format($prod['costo'], 2); ?></div>
        </div>
    <?php } ?>
</section>

    <div id="mensaje_carrito"></div>

    <footer>
        <p>&copy; 2026 L'Arôme Parfumerie. Todos los derechos reservados.</p>
        <p>Términos y condiciones | Política de privacidad | Síguenos en Redes Sociales</p>
    </footer>

</body>
</html>