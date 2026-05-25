<?php 
    require "menu.php"; 

    //session_start();
    //if (!isset($_SESSION['idUser'])) {
   // header("Location: index.php");
    //exit();
//}
    ?>


<?php
// Proyecto/administrador/empleados_lista.php
require "funciones/conecta.php";
$con = conecta();

$sql = "SELECT *
        FROM empleados
        WHERE eliminado = 0";
$res = $con->query($sql);
$num = $res->num_rows; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Empleados</title>
    
    <style>
      
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }


        .btn-nuevo {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .tabla-divs {
            display: flex;
            flex-direction: column;
            border: 1px solid #000;
            width: 100%;
        }

        .fila {
            display: flex;
            border-bottom: 1px solid #000;
        }

   
        .fila:last-child {
            border-bottom: none; 
        }


        .encabezado {
            background-color: #333;
            color: white;
            font-weight: bold;
        }

        .celda {
            flex: 1; 
            padding: 10px;
            border-right: 1px solid #ccc;
            text-align: center;
            word-break: break-all; /* para que no se mueva cuando el correo es largo */
        }

        
        .celda:last-child {
            border-right: none;
        }
    </style>

<script src="JS/jquery-3.3.1.min.js"></script>

    <script>
    function eliminaEmpleado(id) {
        var confirmar = confirm("¿Estás seguro de que quieres eliminar al empleado?");
        
        if (confirmar == true) {
            
            $.ajax({
                url      : 'empleados_elimina.php',
                type     : 'post',
                dataType : 'text',
                data     : 'id=' + id, 
                success  : function(res) {
                    
                    if (res == "1") {
                        
                        $("#fila" + id).hide();
                    } else {
                        alert("Empleado borrado de la base de datos");
                    }
                },
                error: function() {
                    alert('Error archivo no encontrado');
                }
            });
        }
        
    }   
    </script>
</head>
<body>

    <h1>Listado de empleados (<?php echo $num; ?>)</h1>
    <a href="empleados_alta.php" class="btn-nuevo">Crear nuevo registro</a>

    <div class="tabla-divs">
        
        <div class="fila encabezado">
            <div class="celda">id</div>
            <div class="celda">Nombre completo</div>
            <div class="celda">Correo</div>
            <div class="celda">Rol</div>
            <div class="celda">Ver detalle *</div>
            <div class="celda">Editar *</div>
            <div class="celda">Eliminar *</div>
        </div>

        <?php
        while ($row = $res->fetch_array()) {
            
            $id = $row["id"];
            $nombre = $row["nombre"]. ' '.$row["apellidos"];
            $correo = $row["correo"];
            $rol = $row["rol"];
            $rol_txt = ($rol == 1) ? "Gerente" : "Ejecutivo";

            
            echo '<div class="fila" id="fila' . $id . '">'; // se debe agregar id=fila al contenedor principal para que se pueda ocultar
            echo '  <div class="celda">' . $id . '</div>';
            echo '  <div class="celda">' . $nombre . '</div>';
            echo '  <div class="celda">' . $correo . '</div>';
            echo '  <div class="celda">' . $rol_txt . '</div>';
            
            echo '  <div class="celda"> ';
            echo ' <a href = "empleado_detalle.php?id=' . $id . ' "> Ver detalle </a> ';
            echo '  </div>'; 
            
            echo '  <div class="celda"> ';
            echo ' <a href = "empleado_editar.php?id=' . $id . ' "> Editar </a> ';
            echo '  </div>'; 
            

            echo '  <div class="celda">';
            echo '      <a href="#" onclick="eliminaEmpleado(' . $id . '); return false;">Eliminar</a>';
            echo '  </div>';
            
//incluir menu.php
            echo '</div>'; 
        }
        ?>

    </div>

</body>
</html>