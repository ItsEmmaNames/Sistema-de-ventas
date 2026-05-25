<?php
// carrito.php
session_start();
if (!isset($_SESSION['idCliente'])) {
    header("Location: login.php");
    exit();
}

require "administrador/funciones/conecta.php";
$con = conecta();
$id_cliente = $_SESSION['idCliente'];

// checa si hay pedido abierto
$sql_pedido = "SELECT id FROM pedidos WHERE id_cliente = $id_cliente AND status = 0";
$res_pedido = $con->query($sql_pedido);

$tiene_pedido = false;
$productos_carrito = [];

if ($res_pedido->num_rows > 0) {
    $tiene_pedido = true;
    $row_pedido = $res_pedido->fetch_array();
    $id_pedido = $row_pedido['id'];

    // junta la tabla de detalle con la de productos para traer los nombres
    $sql_detalle = "SELECT pp.id AS id_detalle, pp.cantidad, pp.precio, p.nombre 
                    FROM pedidos_productos pp 
                    INNER JOIN productos p ON pp.id_producto = p.id 
                    WHERE pp.id_pedido = $id_pedido";
    $productos_carrito = $con->query($sql_detalle);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de Compras - L'ARÔME</title>
    <script src="administrador/JS/jquery-3.3.1.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,600;1,400&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Montserrat', sans-serif; margin: 0; background-color: #fff; color: #333; }
        header { background-color: #f9f3f4; padding: 20px 50px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eaeaea; }
        .logo { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: bold; color: #c5a365; text-decoration: none; letter-spacing: 2px; }
        nav a { text-decoration: none; color: #333; margin-left: 20px; font-weight: bold; font-size: 14px; text-transform: uppercase; }
        nav a:hover { color: #c5a365; }

        .contenedor { max-width: 900px; margin: 50px auto; padding: 20px; }
        h2 { font-family: 'Playfair Display', serif; color: #222; font-size: 28px; border-bottom: 2px solid #c5a365; padding-bottom: 10px; }

        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 12px; text-align: center; }
        th { background-color: #f9f9f9; font-weight: 600; }
        .input-cantidad { width: 60px; padding: 5px; text-align: center; }
        .link-eliminar { color: #d9534f; text-decoration: none; font-weight: bold; cursor: pointer; }
        .link-eliminar:hover { text-decoration: underline; }

        .total-fila { font-weight: bold; font-size: 18px; background-color: #f9f3f4; }
        .btn-continuar { display: inline-block; background-color: #c5a365; color: white; border: none; padding: 12px 25px; cursor: pointer; font-weight: bold; text-decoration: none; margin-top: 20px; font-size: 16px; }
        .btn-continuar:hover { background-color: #a8884d; }

        .mensaje-vacio { text-align: center; font-size: 18px; padding: 50px; color: #777; }
        footer { background-color: #333; color: #fff; text-align: center; padding: 20px; margin-top: 80px; font-size: 12px; }
    </style>

    <script>
        function actualizaCantidad(id_detalle, precio) {
            var cantidad = $("#cant_" + id_detalle).val();
            if(cantidad > 0) {
                $.ajax({
                    url: 'carrito_actualiza.php',
                    type: 'POST',
                    data: { id: id_detalle, cantidad: cantidad },
                    success: function(res) {
                        if($.trim(res) == "1") {
                            
                            var nuevoSubtotal = cantidad * precio;
                            $("#subtotal_" + id_detalle).html("$" + nuevoSubtotal.toFixed(2));
                            recalcularTotal();
                        }
                    }
                });
            }
        }

        function eliminaDelCarrito(id_detalle) {
            if(confirm("¿Deseas eliminar este producto del pedido?")) {
                $.ajax({
                    url: 'carrito_elimina.php',
                    type: 'POST',
                    data: { id: id_detalle },
                    success: function(res) {
                        if($.trim(res) == "1") {
                            // elimina el renglon
                            $("#fila_" + id_detalle).remove();
                            recalcularTotal();
                            
                            // si ya no hay productos, refresca para que actualice
                            if($(".fila-producto").length == 0) {
                                location.reload();
                            }
                        }
                    }
                });
            }
        }

        function recalcularTotal() {
            var total = 0;
            // Sumamos todos los textos que tengan la clase .txt-subtotal
            $(".txt-subtotal").each(function() {
                var valor = $(this).text().replace("$", "").replace(/,/g, "");
                total += parseFloat(valor);
            });
            $("#gran_total").text("$" + total.toFixed(2));
        }
    </script>
</head>
<body>

    <header>
        <a href="index.php" class="logo">L'ARÔME</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="productos.php">Productos</a>
            <a href="contacto.php">Contacto</a>
            <a href="carrito.php">Ver carrito</a>
            <a href="salir.php">Salir</a>
        </nav>
    </header>

    <div class="contenedor">
        <h2>Pedido 1/2 - Tu Carrito</h2>

        <?php if (!$tiene_pedido || $productos_carrito->num_rows == 0) { ?>
            <div class="mensaje-vacio">Aún no hay productos en tu carrito. <br><br> <a href="productos.php" style="color: #c5a365;">Ir al catálogo</a></div>
        <?php } else { ?>
            
            <table>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Costo unitario</th>
                    <th>Subtotal</th>
                    <th>Acciones</th>
                </tr>

                <?php 
                $gran_total = 0;
                while($row = $productos_carrito->fetch_array()) { 
                    $id_det = $row['id_detalle'];
                    $precio = $row['precio'];
                    $subtotal = $row['cantidad'] * $precio;
                    $gran_total += $subtotal;
                ?>
                    <tr id="fila_<?php echo $id_det; ?>" class="fila-producto">
                        <td><?php echo $row['nombre']; ?></td>
                        <td>
                            <input type="number" id="cant_<?php echo $id_det; ?>" class="input-cantidad" value="<?php echo $row['cantidad']; ?>" min="1" onchange="actualizaCantidad(<?php echo $id_det; ?>, <?php echo $precio; ?>);">
                        </td>
                        <td>$<?php echo number_format($precio, 2); ?></td>
                        <td id="subtotal_<?php echo $id_det; ?>" class="txt-subtotal">$<?php echo number_format($subtotal, 2, '.', ''); ?></td>
                        <td><a class="link-eliminar" onclick="eliminaDelCarrito(<?php echo $id_det; ?>);">Eliminar</a></td>
                    </tr>
                <?php } ?>

                <tr>
                    <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL:</td>
                    <td colspan="2" class="total-fila" id="gran_total">$<?php echo number_format($gran_total, 2, '.', ''); ?></td>
                </tr>
            </table>

            <br>
            <a href="carrito2.php" class="btn-continuar">Continuar</a>

        <?php } ?>
    </div>

    <footer>
        <p>Todos los derechos reservados 2026 | Términos y condiciones | Política de privacidad | Redes sociales</p>
    </footer>

</body>
</html>