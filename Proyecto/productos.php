<?php
// productos.php
session_start();
require "administrador/funciones/conecta.php";
$con = conecta();


$sql = "SELECT * FROM productos WHERE eliminado = 0";
$res = $con->query($sql); //consulta a todos los productos
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - L'ARÔME</title>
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
        
        body { font-family: Arial, sans-serif; margin: 0; background-color: #fff; color: #333; }
        
        
        header { background-color: #f9f3f4; padding: 20px 50px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eaeaea; }
        .logo { font-size: 24px; font-weight: bold; color: #c5a365; text-decoration: none; letter-spacing: 2px; }
        nav a { text-decoration: none; color: #333; margin-left: 20px; font-weight: bold; }
        
       
        .contenedor { padding: 40px 50px; text-align: center; }
        .reticula { display: flex; flex-wrap: wrap; gap: 30px; justify-content: center; margin-top: 30px; }
        
        .tarjeta { border: 1px solid #ccc; padding: 15px; width: 220px; background-color: #fcfcfc; }
        .tarjeta img { width: 100%; height: 200px; object-fit: cover; }
        .tarjeta a { text-decoration: none; color: #333; }
        .tarjeta a:hover { color: #c5a365; }
        
        .precio { color: #c5a365; font-size: 18px; font-weight: bold; margin: 10px 0; }
        .codigo { font-size: 12px; color: #777; margin-bottom: 10px; }
        
        
        .controles-compra { margin-top: 15px; padding-top: 15px; border-top: 1px dashed #ccc; }
        .input-cantidad { width: 50px; padding: 5px; text-align: center; margin-right: 5px; }
        .btn-comprar { background-color: #c5a365; color: white; border: none; padding: 6px 12px; cursor: pointer; font-weight: bold; }
        .btn-comprar:hover { background-color: #a8884d; }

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
                <a href="login.php">Login</a>
            <?php } ?>
        </nav>
    </header>

    <div class="contenedor">
        <h2>Nuestro Catálogo de Perfumes</h2>
        
        <div class="reticula">
            <?php while($row = $res->fetch_array()) { ?>
                <div class="tarjeta">
                    <a href="producto_detalle.php?id=<?php echo $row['id']; ?>">
                        <img src="administrador/Imagenes/<?php echo $row['archivo']; ?>" alt="Perfume">
                        <h3><?php echo $row['nombre']; ?></h3>
                    </a>
                    
                    <div class="codigo">Cod: <?php echo $row['codigo']; ?></div>
                    <div class="precio">$<?php echo number_format($row['costo'], 2); ?></div>
                    
                    <?php if (isset($_SESSION['idCliente'])) { ?>
                        <div class="controles-compra">
                            <input type="number" class="input-cantidad" value="1" min="1" id="cant_<?php echo $row['id']; ?>">
                            <button class="btn-comprar" onclick="agregarAlCarrito(<?php echo $row['id']; ?>);">Comprar</button>

                            <input type="number" id="cant_<?php echo $row['id']; ?>" class="input-cantidad" value="1" min="1" max="<?php echo $row['stock']; ?>">
                            <button class="btn-comprar" onclick="agregarAlCarrito(<?php echo $row['id']; ?>);">Agregar al Carrito</button>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>

    <div id="mensaje_carrito"></div>

    <footer>
        <p>Todos los derechos reservados 2026 | Términos y condiciones | Política de privacidad | Redes sociales</p>
    </footer>

</body>
</html>