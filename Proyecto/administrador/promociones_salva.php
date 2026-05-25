<?php
//promociones_salva.php
session_start();
if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }

require "funciones/conecta.php";
$con = conecta();

$nombre = $_POST['nombre'];

$archivo_nombre   = $_FILES['archivo']['name'];
$archivo_temporal = $_FILES['archivo']['tmp_name'];
$arreglo   = explode(".", $archivo_nombre);
$extension = end($arreglo);
$carpeta = "Imagenes/";
$nombre_encriptado = md5_file($archivo_temporal) . "." . $extension;

copy($archivo_temporal, $carpeta . $nombre_encriptado);

$sql = "INSERT INTO promociones (nombre, archivo, eliminado) 
        VALUES ('$nombre', '$nombre_encriptado', 0)";
$con->query($sql);

header("Location: promociones_lista.php");
exit();
?>