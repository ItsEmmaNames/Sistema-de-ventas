<?php 
    require "menu.php"; 
    if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }
    require "funciones/conecta.php";
    $con = conecta();
    $id = $_REQUEST['id'];

    $sql = "SELECT * FROM clientes WHERE eliminado = 0 AND id = $id";
    $res = $con->query($sql);
    $row = $res->fetch_array(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Clientes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .fondo{ background-color: #e3f2fd; border: 2px solid #90caf9; padding: 20px; width: 400px; margin-bottom: 20px; }
        .renglon { display: flex; padding: 8px 0; }
        .renglon:last-child { border-bottom: none; }
        .etiqueta { font-weight: bold; width: 100px; }
        .valor { color: #333333; flex: 1; }
        .regresar { display: inline-block; background-color: #a6ccf1ab; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Datos del cliente</h1>
    <?php
        $id = $row["id"];
        $nombre = $row["nombre"]. ' '.$row["apellidos"];
        $correo = $row["correo"];
        $telefono = $row["telefono"]; 
        $status_txt = ($row['eliminado'] == 0) ? "Activo" : "Inactivo";

        echo '<div class="fondo">';
        echo '<div class="renglon"> <div class="etiqueta">ID:</div> <div class="valor">' . $id . '</div> </div>'; 
        echo '<div class="renglon"> <div class="etiqueta">Nombre:</div> <div class="valor">' . $nombre . '</div> </div>'; 
        echo '<div class="renglon"> <div class="etiqueta">Correo:</div> <div class="valor">' . $correo . '</div> </div>'; 
        echo '<div class="renglon"> <div class="etiqueta">Teléfono:</div> <div class="valor">' . $telefono . '</div> </div>'; 
        echo '<div class="renglon"> <div class="etiqueta">Status:</div> <div class="valor">' . $status_txt . '</div> </div>';
        echo '</div>'; 
    ?>
    <br><br>
    <div class="regresar"><a href="clientes_lista.php">Regresar al listado</a></div>
</body>
</html>