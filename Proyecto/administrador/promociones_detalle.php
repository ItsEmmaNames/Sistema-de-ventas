<?php 
//promociones_detalle.php
    require "menu.php"; 
    if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }
    require "funciones/conecta.php";
    $con = conecta();
    $id = $_REQUEST['id'];

    $sql = "SELECT * FROM promociones WHERE eliminado = 0 AND id = $id";
    $res = $con->query($sql);
    $row = $res->fetch_array(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Promoción</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .fondo{ background-color: #e3f2fd; border: 2px solid #90caf9; padding: 20px; width: 400px; margin-bottom: 20px; }
        .renglon { display: flex; padding: 8px 0; border-bottom: 1px solid #bbdefb; }
        .renglon:last-child { border-bottom: none; }
        .etiqueta { font-weight: bold; width: 100px; }
        .valor { color: #333333; flex: 1; }
        .regresar { display: inline-block; background-color: #a6ccf1ab; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Datos de la promoción</h1>
    <?php
        $id = $row["id"];
        $nombre = $row["nombre"];
        $status_txt = ($row['eliminado'] == 0) ? "Activo" : "Inactivo";
        $archivo_foto = $row["archivo"]; 

        echo ' <div class="fondo"> ';
        echo '<div class="renglon"> <div class="etiqueta">ID:</div> <div class="valor">' . $id . '</div> </div>'; 
        echo '<div class="renglon"> <div class="etiqueta">Nombre:</div> <div class="valor">' . $nombre . '</div> </div>'; 
        echo '<div class="renglon"> <div class="etiqueta">Status:</div> <div class="valor">' . $status_txt . '</div> </div>';
        echo '<div class="renglon"> <div class="etiqueta">Foto:</div> <div class="valor"> <img src="Imagenes/' . $archivo_foto . '" width="150" style="border-radius: 8px; border: 1px solid #ccc;"> </div> </div> ';
        echo '</div>'; 
    ?>
    <br><br>
    <div class="regresar"><a href="promociones_lista.php" text-decoration: none;">Regresar al listado</a></div>
</body>
</html>