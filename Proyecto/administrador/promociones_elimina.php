<?php
//promociones_elimina.php
session_start();
if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }
require "funciones/conecta.php";
$con = conecta();
$id = $_POST['id'];
$sql = "UPDATE promociones SET eliminado = 1 WHERE id = $id";
$res = $con->query($sql);
if ($res) { echo "1"; } else { echo "0"; }
?>