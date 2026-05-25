<?php
// carrito_finaliza.php
session_start();
if (!isset($_SESSION['idCliente'])) { header("Location: login.php"); exit(); }

require "administrador/funciones/conecta.php";
$con = conecta();
$id_cliente = $_SESSION['idCliente'];

// cambia el status a 1 
$sql = "UPDATE pedidos SET status = 1 WHERE id_cliente = $id_cliente AND status = 0";
$con->query($sql);


header("Location: carrito_exito.php");
exit();
?>