<?php
session_start();
if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }
require "funciones/conecta.php";
$con = conecta();

$id        = $_POST['id'];
$nombre    = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$correo    = $_POST['correo'];
$pass      = $_POST['pass'];
$telefono  = $_POST['telefono'];


$sql = "UPDATE clientes SET nombre='$nombre', apellidos='$apellidos', correo='$correo', telefono='$telefono'";

if ($pass != "") {
    $passEnc = md5($pass);
    $sql .= ", pass='$passEnc'";
}

$sql .= " WHERE id = $id";
$con->query($sql);

header("Location: clientes_lista.php");
exit();
?>