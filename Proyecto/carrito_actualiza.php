<?php
session_start();
require "administrador/funciones/conecta.php";
$con = conecta();

$id_detalle = $_POST['id'];
$cantidad = $_POST['cantidad'];

$sql = "UPDATE pedidos_productos SET cantidad = $cantidad WHERE id = $id_detalle";
if($con->query($sql)) {
    echo "1";
} else {
    echo "0";
}
?>