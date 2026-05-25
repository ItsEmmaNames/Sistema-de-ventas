<?php
session_start();
if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }
require "funciones/conecta.php";
$con = conecta();


$nombre      = $_POST['nombre'];
$codigo      = $_POST['codigo'];
$descripcion = $_POST['descripcion'];
$costo       = $_POST['costo'];
$stock       = $_POST['stock'];


$archivo_nombre   = $_FILES['archivo']['name'];
$archivo_temporal = $_FILES['archivo']['tmp_name'];
$arreglo   = explode(".", $archivo_nombre);
$extension = end($arreglo);

$carpeta = "Imagenes/";
$nombre_encriptado = md5_file($archivo_temporal) . "." . $extension;
copy($archivo_temporal, $carpeta . $nombre_encriptado);


$sql = "INSERT INTO productos (nombre, codigo, descripcion, costo, stock, archivo, eliminado) 
        VALUES ('$nombre', '$codigo', '$descripcion', $costo, $stock, '$nombre_encriptado', 0)";
$con->query($sql);

header("Location: productos_lista.php");
exit();
?>