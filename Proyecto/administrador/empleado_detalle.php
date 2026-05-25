<?php 
    require "menu.php"; 

    //session_start();
if (!isset($_SESSION['idUser'])) {
    header("Location: index.php");
    exit();
}

    ?>
<?php
// Proyecto/administrador/empleados_detalle.php
require "funciones/conecta.php";
$con = conecta();
$id = $_REQUEST['id'];

$sql = "SELECT *
        FROM empleados
        WHERE eliminado = 0 AND id = $id";
$res = $con->query($sql);
$num = $res->num_rows; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de empleados</title>
    
    <style>
   
    .fondo{
        background-color: #e3f2fd; 
        border: 2px solid #90caf9; 
        padding: 20px;             
        width: 400px;              
        margin-bottom: 20px;       
    }

  
    .renglon {
        display: flex;             
        padding: 8px 0;            
      
    }

    
    .renglon:last-child {
        border-bottom: none;
    }


    .etiqueta {
        font-weight: bold;        
        width: 100px;             
                
    }

    .valor {
        color: #333333;     
    }

    .regresar {
            display: inline-block;
            background-color: #a6ccf1ab;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
            }
</style>


</head>
<body>

    <h1>Datos del empleado</h1>
        <?php
         $row = $res->fetch_array() ;
            
            $id = $row["id"];
            $nombre = $row["nombre"]. ' '.$row["apellidos"];
            $correo = $row["correo"];
            $rol = $row["rol"];
            $rol_txt = ($rol == 1) ? "Gerente" : "Ejecutivo";
             // Para poder agregar el status 
             $status = $row['eliminado']; 
             $status_txt = ($status == 0) ? "Activo" : "Inactivo";

             $archivo_foto = $row["archivo"]; //para la foto

        echo ' <div class="fondo"> ';


        echo '<div class="renglon"> ';
        echo '  <div class="etiqueta">ID:</div>';
        echo '  <div class="valor">' . $id . '</div>';
        echo '</div>'; 
        
        
        echo '<div class="renglon">';
        echo '  <div class="etiqueta">Nombre:</div>';
        echo '  <div class="valor">' . $nombre . '</div>';
        echo '</div>'; 

       
        echo '<div class="renglon">';
        echo '  <div class="etiqueta">Correo:</div>';
        echo '  <div class="valor">' . $correo . '</div>';
        echo '</div>'; 


        echo '<div class="renglon">';
        echo '  <div class="etiqueta">Status:</div>';
        echo '  <div class="valor">' . $status_txt . '</div>';
        echo '</div>';

       
        echo '<div class="renglon">';
        echo '  <div class="etiqueta">Rol:</div>';
        echo '  <div class="valor">' . $rol_txt . '</div>';
        echo '</div>';
            
        echo ' <div class="renglon"> ';
        echo ' <div class="etiqueta">Foto:</div> ';
        echo '  <div class="valor"> ';
        echo '  <img src="Imagenes/' . $archivo_foto . '" width="150" style="border-radius: 8px; border: 1px solid #ccc;"> ';
        echo '  </div> ';
        
            echo '</div>'; 
        
        ?>
    
    <br><br>
    <?php  
    echo ' <div class="regresar">';
    echo '  <a href="empleados_lista.php">Regresar al listado</a> ' ;
    echo ' </div>';
    ?>

</body>
</html>