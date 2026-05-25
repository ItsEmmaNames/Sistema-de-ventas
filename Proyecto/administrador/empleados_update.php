<?php
// Proyecto/administrador/empleados_update.php
require "funciones/conecta.php";
$con = conecta();

$id        = $_POST['id'];
$nombre    = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$correo    = $_POST['correo'];
$pass      = $_POST['pass'];
$rol       = $_POST['rol'];

//para actualizar la consulta
$sql = "UPDATE empleados SET nombre='$nombre', apellidos='$apellidos', correo='$correo', rol=$rol";

// Si se escribió una contraseña, la encriptamos y la agregamos al query
if ($pass != "") {
    $passEnc = md5($pass);
    $sql .= ", pass='$passEnc'";
}

//para actualizar la foto

$archivo_nombre = $_FILES['archivo']['name'];

if ($archivo_nombre != "") { // Si el nombre no está vacío, significa que sí subieron algo
    
    $archivo_temporal = $_FILES['archivo']['tmp_name'];
    
    // Obtenemos la extensión
    $arreglo = explode(".", $archivo_nombre);
    $extension = end($arreglo);
    
    // Encriptamos y movemos a la carpeta
    $carpeta = "Imagenes/";
    $nombre_encriptado = md5_file($archivo_temporal) . "." . $extension;
    copy($archivo_temporal, $carpeta . $nombre_encriptado);
    
    // Le "pegamos" la actualización del archivo a la consulta
    $sql .= ", archivo='$nombre_encriptado'"; 
}

$sql .= " WHERE id = $id";

$con->query($sql);

header("Location: empleados_lista.php");
exit();
?>