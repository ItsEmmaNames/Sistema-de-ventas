<?php
// carrito2.php
session_start();
if (!isset($_SESSION['idCliente'])) {
    header("Location: login.php");
    exit();
}

require "administrador/funciones/conecta.php";
$con = conecta();
$id_cliente = $_SESSION['idCliente'];

// busca el pedido abierto
$sql_pedido = "SELECT id FROM pedidos WHERE id_cliente = $id_cliente AND status = 0";
$res_pedido = $con->query($sql_pedido);

if ($res_pedido->num_rows == 0) {
    // Si no hay pedido abierto, lo regresamos al carrito1
    header("Location: carrito.php");
    exit();
}

$row_pedido = $res_pedido->fetch_array();
$id_pedido = $row_pedido['id'];


$sql_detalle = "SELECT pp.cantidad, pp.precio, p.nombre 
                FROM pedidos_productos pp 
                INNER JOIN productos p ON pp.id_producto = p.id 
                WHERE pp.id_pedido = $id_pedido";
$productos_carrito = $con->query($sql_detalle);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmar Pedido - L'ARÔME</title>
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
        .total-fila { font-weight: bold; font-size: 18px; background-color: #f9f3f4; }
        
        .btn-regresar { display: inline-block; background-color: #777; color: white; border: none; padding: 12px 25px; text-decoration: none; font-weight: bold; margin-top: 20px; font-size: 16px; margin-right: 15px; }
        .btn-finalizar { display: inline-block; background-color: #c5a365; color: white; border: none; padding: 12px 25px; cursor: pointer; font-weight: bold; text-decoration: none; margin-top: 20px; font-size: 16px; }
        .btn-finalizar:hover { background-color: #a8884d; }

        
        .confirmacion-fondo { 
        display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
        background-color: rgba(0,0,0,0.6); z-index: 1000; 
        justify-content: center; align-items: center; 
        }
        .confirmacion-caja { 
        background-color: #fff; padding: 30px; border-radius: 8px; text-align: center; 
        max-width: 400px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); 
        }
.confirmacion-caja h3 { font-family: 'Playfair Display', serif; color: #222; margin-top: 0; }
.btn-si { background-color: #c5a365; color: white; border: none; padding: 10px 20px; cursor: pointer; font-weight: bold; margin: 10px; font-size: 14px; }
.btn-no { background-color: #777; color: white; border: none; padding: 10px 20px; cursor: pointer; font-weight: bold; margin: 10px; font-size: 14px; }

        footer { background-color: #333; color: #fff; text-align: center; padding: 20px; margin-top: 80px; font-size: 12px; }
    </style>

<script>
    function abrirConfirmacion() {
        document.getElementById("ventanaConfirmacion").style.display = "flex";
    }
    function cerrarConfirmacion() {
        document.getElementById("ventanaConfirmacion").style.display = "none";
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
        <h2>Pedido 2/2 - Resumen de tu compra</h2>
            
        <table>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Costo unitario</th>
                <th>Subtotal</th>
            </tr>

            <?php 
            $gran_total = 0;
            while($row = $productos_carrito->fetch_array()) { 
                $subtotal = $row['cantidad'] * $row['precio'];
                $gran_total += $subtotal;
            ?>
                <tr>
                    <td><?php echo $row['nombre']; ?></td>
                    <td><?php echo $row['cantidad']; ?></td>
                    <td>$<?php echo number_format($row['precio'], 2); ?></td>
                    <td>$<?php echo number_format($subtotal, 2); ?></td>
                </tr>
            <?php } ?>

            <tr>
                <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL:</td>
                <td class="total-fila">$<?php echo number_format($gran_total, 2); ?></td>
            </tr>
        </table>

        <br>
        <a href="carrito.php" class="btn-regresar">Regresar </a>
        <button class="btn-finalizar" onclick="abrirConfirmacion();">Finalizar Pedido </button>

    <div id="ventanaConfirmacion" class="confirmacion-fondo">
     <div class="confirmacion-caja">
        <h3>Confirmación de Pedido</h3>
        <p>¿Estás seguro de que deseas finalizar este pedido?</p>
        <button class="btn-no" onclick="cerrarConfirmacion();">Cancelar</button>
        <button class="btn-si" onclick="window.location.href='carrito_finaliza.php';">finalizar</button>
    </div>
</div>
    </div>

    <footer>
        <p>Todos los derechos reservados 2026 | Términos y condiciones | Política de privacidad | Redes sociales</p>
    </footer>

</body>
</html>