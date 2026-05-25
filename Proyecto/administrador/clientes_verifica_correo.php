<?php
require "funciones/conecta.php";
$con = conecta();
$correo = $_REQUEST['correo'];

$sql = "SELECT * FROM clientes WHERE correo = '$correo' AND eliminado = 0";
$res = $con->query($sql);

if ($res->num_rows > 0) { echo "1"; } else { echo "0"; }
?>