<?php
// producto_detalle.php
session_start();
require "administrador/funciones/conecta.php";
$con = conecta();

$id = $_REQUEST['id'];


$sql = "SELECT * FROM productos WHERE id = $id AND eliminado = 0";
$res = $con->query($sql);
$row = $res->fetch_array();

// por seguridad, si ponen un id que no existe
if(!$row){
    header("Location: productos.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $row['nombre']; ?> - L'ARÔME</title>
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
        
       
        .detalle-contenedor { display: flex; max-width: 800px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; background-color: #fcfcfc; }
        .detalle-img { flex: 1; text-align: center; border-right: 1px solid #ccc; padding-right: 20px; }
        .detalle-img img { width: 300px; height: 300px; object-fit: cover; }
        
        .detalle-info { flex: 1; padding-left: 20px; }
        .detalle-info h2 { margin-top: 0; color: #333; }
        .precio { color: #c5a365; font-size: 24px; font-weight: bold; margin: 15px 0; }
        .descripcion { line-height: 1.6; color: #555; margin-bottom: 20px; }
        .stock-codigo { font-size: 14px; color: #777; margin-bottom: 5px; }

        .controles-compra { margin-top: 25px; padding-top: 20px; border-top: 1px dashed #ccc; }
        .input-cantidad { width: 60px; padding: 8px; text-align: center; margin-right: 10px; }
        .btn-comprar { background-color: #c5a365; color: white; border: none; padding: 10px 20px; cursor: pointer; font-weight: bold; font-size: 16px; }
        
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

    <div class="detalle-contenedor">
        <div class="detalle-img">
            <img src="administrador/Imagenes/<?php echo $row['archivo']; ?>" alt="Perfume">
        </div>
        
        <div class="detalle-info">
            <h2><?php echo $row['nombre']; ?></h2>
            <div class="stock-codigo">Código: <?php echo $row['codigo']; ?></div>
            <div class="stock-codigo">Stock disponible: <?php echo $row['stock']; ?> unidades</div>
            
            <div class="precio">$<?php echo number_format($row['costo'], 2); ?></div>
            
            <div class="descripcion">
                <?php echo nl2br($row['descripcion']); ?>
            </div>

            <?php if (isset($_SESSION['idCliente'])) { ?>
                <div class="controles-compra">
                            <input type="number" id="cant_<?php echo $row['id']; ?>" class="input-cantidad" value="1" min="1" max="<?php echo $row['stock']; ?>">
                            <button class="btn-comprar" onclick="agregarAlCarrito(<?php echo $row['id']; ?>);">Agregar al Carrito</button>
                        </div>
            <?php } else { ?>
                <p style="color: red; font-size: 14px; margin-top: 20px;">
                    <i>Inicia sesión para poder agregar este producto al carrito.</i>
                </p>
            <?php } ?>
        </div>
    </div>

    <div id="mensaje_carrito"></div>

    <footer>
        <p>Todos los derechos reservados 2026 | Términos y condiciones | Política de privacidad | Redes sociales</p>
    </footer>

</body>
</html>