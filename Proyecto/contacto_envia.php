<?php
// contacto_envia.php

//SOLUCION AL CORREO
//  se configuraron 2 archivos de XAMPP el php.ini y sendmail.ini, agregando el correo personal
// y una contraseña especifica para ello de 16 letras, se conecta al correo y lo manda desde ahi.

$nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
$correo = isset($_POST['correo']) ? $_POST['correo'] : '';
$asunto = isset($_POST['asunto']) ? $_POST['asunto'] : '';
$mensaje_texto = isset($_POST['mensaje']) ? $_POST['mensaje'] : '';

// validacion para que no llegue vacio
if ($nombre == '' || $correo == '' || $asunto == '' || $mensaje_texto == '') {
    // error
    header("Location: contacto.php?status=error");
    exit();
}


$para = "emmanuelortiz529@gmail.com"; //correo que utiliza
$titulo = "L'AROME Contacto: " . $asunto;

//cuerpo del mensaje
$cuerpo = "Has recibido un nuevo mensaje desde el sistema de pedidos L'AROME.\n\n";
$cuerpo .= "Nombre del cliente: " . $nombre . "\n";
$cuerpo .= "Correo de contacto: " . $correo . "\n\n";
$cuerpo .= "Mensaje:\n" . $mensaje_texto . "\n";

// Cabeceras 
$cabeceras = "From: " . $correo . "\r\n";
$cabeceras .= "Reply-To: " . $correo . "\r\n";
$cabeceras .= "X-Mailer: PHP/" . phpversion();


$envio = mail($para, $titulo, $cuerpo, $cabeceras);

//si funciona regresa
if($envio) {
    header("Location: contacto.php?status=ok");
} else {
    // Si falla marca error
    header("Location: contacto.php?status=error");
}
exit();
?>