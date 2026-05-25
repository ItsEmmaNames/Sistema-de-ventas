<?php
//Proyecto/administrador/funciones/conecta.php

//es la funcion que permite conectarse a nuestra  base de datos
//en PHP la funcion define permite definir constantes, lleva 2 parametros: el nombre y 

define ("HOST", 'localhost:3306'); //conecta al servicio del servidor local y el puerto
define ("BD", 'cms_d07'); //se conecta a la base de datos que creamos 
define ("USER_BD", 'root'); // conecta al usuario root, usuario general
define ("PASS_BD", '');

function conecta() {
    $con = new mysqli (HOST, USER_BD, PASS_BD, BD);
    return $con;
}
?>

