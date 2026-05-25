<?php
// carrito_agrega.php 
session_start();
require "administrador/funciones/conecta.php";
$con = conecta();

// para cachar variables del AJAX
$id_producto = $_POST['id_producto'];
$cantidad = $_POST['cantidad'];
$id_cliente = $_SESSION['idCliente'];

// para tener el precio del producto
$sql_prod = "SELECT costo FROM productos WHERE id = $id_producto";
$res_prod = $con->query($sql_prod);
$row_prod = $res_prod->fetch_array();
$precio = $row_prod['costo'];

// para ver si ya hay un pedido abierto
$sql_pedido = "SELECT id FROM pedidos WHERE id_cliente = $id_cliente AND status = 0";
$res_pedido = $con->query($sql_pedido);

if ($res_pedido->num_rows > 0) {
    // si sí, se saca el ID
    $row_pedido = $res_pedido->fetch_array();
    $id_pedido = $row_pedido['id'];
} else {
    // se crea uno sino
    $fecha = date("Y-m-d H:i:s");
    $sql_nuevo_pedido = "INSERT INTO pedidos (fecha, id_cliente, status) VALUES ('$fecha', $id_cliente, 0)";
    $con->query($sql_nuevo_pedido);
    
    // id del pedido
    $id_pedido = $con->insert_id; 
}

// veridicacion si el pedido está en el carrito
$sql_detalle = "SELECT id, cantidad FROM pedidos_productos WHERE id_pedido = $id_pedido AND id_producto = $id_producto";
$res_detalle = $con->query($sql_detalle);

if ($res_detalle->num_rows > 0) {
    // si está se incrementa la cantidad
    $row_detalle = $res_detalle->fetch_array();
    $id_detalle = $row_detalle['id'];
    $cantidad_nueva = $row_detalle['cantidad'] + $cantidad;
    
    $sql_update = "UPDATE pedidos_productos SET cantidad = $cantidad_nueva WHERE id = $id_detalle";
    $con->query($sql_update);
} else {
    // sino se agrega
    $sql_insert = "INSERT INTO pedidos_productos (id_pedido, id_producto, cantidad, precio) 
                   VALUES ($id_pedido, $id_producto, $cantidad, $precio)";
    $con->query($sql_insert);
}


echo "1";
?>