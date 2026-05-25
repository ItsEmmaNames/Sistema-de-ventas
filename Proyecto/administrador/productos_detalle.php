<?php 
    require "menu.php"; 
    if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }
    require "funciones/conecta.php";
    $con = conecta();
    $id = $_REQUEST['id'];

    $sql = "SELECT * FROM productos WHERE eliminado = 0 AND id = $id";
    $res = $con->query($sql);
    $row = $res->fetch_array(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Productos</title>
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
    <h1>Datos del producto</h1>
    <?php
        $id = $row["id"];
        $codigo = $row["codigo"];
        $nombre = $row["nombre"];
        $descripcion = $row["descripcion"];
        $costo = $row["costo"];
        $stock = $row["stock"];
        $status_txt = ($row['eliminado'] == 0) ? "Activo" : "Inactivo";
        $archivo_foto = $row["archivo"]; 

        echo '<div class="fondo">';
        echo '<div class="renglon"> <div class="etiqueta">ID:</div> <div class="valor">' . $id . '</div> </div>'; 
        echo '<div class="renglon"> <div class="etiqueta">Código:</div> <div class="valor">' . $codigo . '</div> </div>'; 
        echo '<div class="renglon"> <div class="etiqueta">Nombre:</div> <div class="valor">' . $nombre . '</div> </div>'; 
        echo '<div class="renglon"> <div class="etiqueta">Descripción:</div> <div class="valor">' . $descripcion . '</div> </div>'; 
        echo '<div class="renglon"> <div class="etiqueta">Costo:</div> <div class="valor">$' . $costo . '</div> </div>'; 
        echo '<div class="renglon"> <div class="etiqueta">Stock:</div> <div class="valor">' . $stock . '</div> </div>'; 
        echo '<div class="renglon"> <div class="etiqueta">Status:</div> <div class="valor">' . $status_txt . '</div> </div>';
        echo '<div class="renglon"> <div class="etiqueta">Foto:</div> <div class="valor"> <img src="Imagenes/' . $archivo_foto . '" width="150" style="border-radius: 8px; border: 1px solid #ccc;"> </div> </div> ';
        echo '</div>'; 
    ?>
    <br><br>
    <div class="regresar"><a href="productos_lista.php">Regresar al listado</a></div>
</body>
</html>