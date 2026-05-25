<?php
// login_valida.php
session_start();

require "administrador/funciones/conecta.php";
$con = conecta();

$correo = $_POST['correo'];
$pass   = $_POST['pass'];


$passEnc = md5($pass);


$sql = "SELECT * FROM clientes 
        WHERE correo = '$correo' AND pass = '$passEnc' AND eliminado = 0";
$res = $con->query($sql);

if ($res->num_rows > 0) {
    
    $row = $res->fetch_array();
    
   
    $_SESSION['idCliente']      = $row['id'];
    $_SESSION['nombreCliente']  = $row['nombre'] . ' ' . $row['apellidos'];
    
    
    header("Location: index.php");
} else {
   
    header("Location: login.php?error=1");
}
exit();
?>