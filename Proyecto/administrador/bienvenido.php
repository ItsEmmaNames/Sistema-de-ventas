<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; margin: 20px; }
        .contenido { text-align: center; margin-top: 50px; }
    </style>
</head>
<body>

    <?php 
    require "menu.php"; 
    //session_start();
    if (!isset($_SESSION['idUser'])) {
    header("Location: index.php");
    exit();
}
    ?>

    <div class="contenido">
        <h1>Hola, bienvenido al sistema de administracion.</h1>
        
    </div>

</body>
</html>