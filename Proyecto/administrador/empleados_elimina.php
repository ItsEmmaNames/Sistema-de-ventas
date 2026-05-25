<?php 
    require "menu.php"; 

    //session_start();
if (!isset($_SESSION['idUser'])) {
    header("Location: index.php");
    exit();
}
    ?>


<?php
//empleados_elimina.php
require "funciones/conecta.php";
$con =conecta();

$id = $_REQUEST['id'];

//$sql = "DELETE FROM empleados WHERE id = $id";
$sql = "UPDATE empleados 
        SET eliminado = 1 
        WHERE id = $id";
$res = $con->query($sql);

if ($res) {
        echo "1"; //es que todo salio bien
} else {
        echo "0"; //hubo un error
}

?>