<?php
// productos_verifica_codigo_edita.php
require "funciones/conecta.php";
$con = conecta();

$codigo = $_REQUEST['codigo'];
$id = $_REQUEST['id'];

$sql = "SELECT * FROM productos WHERE codigo = '$codigo' AND id != $id AND eliminado = 0";
$res = $con->query($sql);

if ($res->num_rows > 0) {
    echo "1"; 
} else {
    echo "0"; 
}
?>