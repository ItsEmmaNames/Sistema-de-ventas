<?php
// productos_verifica_codigo.php
require "funciones/conecta.php";
$con = conecta();

// Usamos REQUEST como lo hace tu profesor por seguridad
$codigo = $_REQUEST['codigo'];

$sql = "SELECT * FROM productos WHERE codigo = '$codigo' AND eliminado = 0";
$res = $con->query($sql);

if ($res->num_rows > 0) {
    echo "1"; 
} else {
    echo "0"; 
}
?>