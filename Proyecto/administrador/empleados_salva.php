
<?php
// Proyecto/administrador/empleados_salva.php
require "funciones/conecta.php";
$con = conecta();


$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$correo = $_POST['correo'];
$pass = $_POST['pass'];
$rol = $_POST['rol'];

$passEnc = md5($pass);

//Codigo de clase para la foto
//cachar variables
$nombre_real = $_FILES['archivo']['name'];
$archivo_temporal = $_FILES['archivo']['tmp_name'];

//extension
$arreglo = explode(".", $nombre_real);
$extension = end($arreglo);

//Carpeta para guardar archivos
$carpeta = "Imagenes/";

//obtener nombre
$encriptado = md5_file($archivo_temporal);
$nuevo_nombre = "$encriptado.$extension";


copy($archivo_temporal, $carpeta.$nuevo_nombre);


$sql = "INSERT INTO empleados (nombre, apellidos, correo, pass, rol, archivo, eliminado) 
        VALUES ('$nombre', '$apellidos', '$correo', '$passEnc', $rol, '$nuevo_nombre', 0)"; //consulta editada :)


$con->query($sql);


header("Location: empleados_lista.php");
exit(); 
?>