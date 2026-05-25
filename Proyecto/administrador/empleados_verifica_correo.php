<?php
// Proyecto/administrador/empleados_verifica_correo.php
require "funciones/conecta.php";
$con = conecta();

$correo = $_REQUEST['correo'];

// Buscamos si hay algún empleado (no eliminado) con ese correo exacto
$sql = "SELECT * FROM empleados WHERE correo = '$correo' AND eliminado = 0";
$res = $con->query($sql);

// Si num_rows es mayor a 0, significa que encontró un duplicado
if ($res->num_rows > 0) {
    echo "1"; // El correo ya existe
} else {
    echo "0"; // El correo está libre
}
?>