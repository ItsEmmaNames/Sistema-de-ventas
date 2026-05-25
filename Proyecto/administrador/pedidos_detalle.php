<?php 
require "menu.php"; 
if (!isset($_SESSION['idUser'])) {
    header("Location: index.php");
    exit();
}

require "funciones/conecta.php";
$con = conecta();
$id_pedido = $_REQUEST['id'];

// Consulta para los datos generales del pedido
$sql_pedido = "SELECT p.id, p.fecha, c.nombre, c.apellidos 
               FROM pedidos p 
               INNER JOIN clientes c ON p.id_cliente = c.id 
               WHERE p.id = $id_pedido AND p.status = 1";
$res_pedido = $con->query($sql_pedido);
$row_pedido = $res_pedido->fetch_array();

// 2. Consulta para listar los productos de ese pedido específico
$sql_productos = "SELECT pp.cantidad, pp.precio, pr.nombre, pr.archivo 
                  FROM pedidos_productos pp 
                  INNER JOIN productos pr ON pp.id_producto = pr.id 
                  WHERE pp.id_pedido = $id_pedido";
$res_productos = $con->query($sql_productos);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Pedido</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        
    
        .fondo { background-color: #e3f2fd; border: 2px solid #90caf9; padding: 20px; width: 600px; margin-bottom: 30px; border-radius: 5px; }
        .renglon { display: flex; padding: 8px 0; border-bottom: 1px solid #bbdefb; }
        .renglon:last-child { border-bottom: none; }
        .etiqueta { font-weight: bold; width: 150px; }
        .valor { color: #333333; flex: 1; }
        
        /* ESTILOS DE LA TABLA FLEXBOX PARA LOS PRODUCTOS */
        .tabla-divs { display: flex; flex-direction: column; border: 1px solid #000; width: 100%; max-width: 900px; }
        .fila { display: flex; border-bottom: 1px solid #000; align-items: center; }
        .fila:last-child { border-bottom: none; }
        .encabezado { background-color: #333; color: white; font-weight: bold; }
        .celda { flex: 1; padding: 10px; border-right: 1px solid #ccc; text-align: center; }
        .celda:last-child { border-right: none; }
        .fila-total { background-color: #f9f9f9; font-weight: bold; font-size: 18px; }

        .regresar { display: inline-block; background-color: #a6ccf1ab; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-top: 30px; }
    </style>
</head>
<body>

    <h1>Detalle del Pedido #<?php echo $row_pedido['id']; ?></h1>

    <div class="fondo">
        <div class="renglon"> 
            <div class="etiqueta">ID de Pedido:</div> 
            <div class="valor"><?php echo $row_pedido['id']; ?></div> 
        </div>
        <div class="renglon"> 
            <div class="etiqueta">Cliente:</div> 
            <div class="valor"><?php echo $row_pedido['nombre'] . ' ' . $row_pedido['apellidos']; ?></div> 
        </div>
        <div class="renglon"> 
            <div class="etiqueta">Fecha de compra:</div> 
            <div class="valor"><?php echo $row_pedido['fecha']; ?></div> 
        </div>
    </div>

    <h2>Productos solicitados</h2>
    
    <div class="tabla-divs">
        <div class="fila encabezado">
            <div class="celda">Imagen</div>
            <div class="celda">Producto</div>
            <div class="celda">Cantidad pedida</div>
            <div class="celda">Costo unitario</div>
            <div class="celda">Subtotal</div>
        </div>

        <?php
        $gran_total = 0;
        while ($prod = $res_productos->fetch_array()) {
            $nombre_prod = $prod['nombre'];
            $cantidad = $prod['cantidad'];
            $precio = $prod['precio'];
            $archivo = $prod['archivo'];
            
            $subtotal = $cantidad * $precio;
            $gran_total += $subtotal;

            echo '<div class="fila">';
            
            echo '  <div class="celda"> <img src="Imagenes/' . $archivo . '" width="60" style="border-radius: 4px;"> </div>';
            echo '  <div class="celda">' . $nombre_prod . '</div>';
            echo '  <div class="celda">' . $cantidad . '</div>';
            echo '  <div class="celda">$' . number_format($precio, 2) . '</div>';
            echo '  <div class="celda">$' . number_format($subtotal, 2) . '</div>';
            echo '</div>';
        }
        ?>

        <div class="fila fila-total">
            <div class="celda" style="flex: 4; text-align: right; padding-right: 20px;">TOTAL DEL PEDIDO:</div>
            <div class="celda" style="flex: 1; color: #c5a365;">$<?php echo number_format($gran_total, 2); ?></div>
        </div>
    </div>

    <a href="pedidos_lista.php" class="regresar" style="color:#000; text-decoration:none;">Regresar al listado de pedidos</a>

</body>
</html>