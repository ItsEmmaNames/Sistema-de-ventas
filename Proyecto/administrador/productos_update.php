<?php
session_start();
if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }
require "funciones/conecta.php";
$con = conecta();

$id          = $_POST['id'];
$nombre      = $_POST['nombre'];
$codigo      = $_POST['codigo'];
$descripcion = $_POST['descripcion'];
$costo       = $_POST['costo'];
$stock       = $_POST['stock'];


$sql = "UPDATE productos SET nombre='$nombre', codigo='$codigo', descripcion='$descripcion', costo=$costo, stock=$stock";


$archivo_nombre = $_FILES['archivo']['name'];
if ($archivo_nombre != "") {
    $archivo_temporal = $_FILES['archivo']['tmp_name'];
    $arreglo = explode(".", $archivo_nombre);
    $extension = end($arreglo);
    
    $carpeta = "Imagenes/";
    $nombre_encriptado = md5_file($archivo_temporal) . "." . $extension;
    copy($archivo_temporal, $carpeta . $nombre_encriptado);
    
    $sql .= ", archivo='$nombre_encriptado'"; 
}

$sql .= " WHERE id = $id";
$con->query($sql);

header("Location: productos_lista.php");
exit();
?>