<?php
session_start();
if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }
require "funciones/conecta.php";
$con = conecta();

$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$correo = $_POST['correo'];
$passEnc = md5($_POST['pass']);
$telefono = $_POST['telefono']; 

$sql = "INSERT INTO clientes (nombre, apellidos, correo, pass, telefono, eliminado) 
        VALUES ('$nombre', '$apellidos', '$correo', '$passEnc', '$telefono', 0)";
$con->query($sql);

header("Location: clientes_lista.php");
exit();
?>