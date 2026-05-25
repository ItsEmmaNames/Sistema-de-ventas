<?php
session_start();
require "administrador/funciones/conecta.php";
$con = conecta();

$id_detalle = $_POST['id'];

$sql = "DELETE FROM pedidos_productos WHERE id = $id_detalle";
if($con->query($sql)) {
    echo "1";
} else {
    echo "0";
}
?>