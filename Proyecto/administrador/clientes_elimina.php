<?php
session_start();
if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }
require "funciones/conecta.php";
$con = conecta();
$id = $_POST['id'];

$sql = "UPDATE clientes SET eliminado = 1 WHERE id = $id";
if ($con->query($sql)) { echo "1"; } else { echo "0"; }
?>