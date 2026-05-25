<?php 
    require "menu.php"; 

    //session_start();
if (!isset($_SESSION['idUser'])) {
    header("Location: index.php");
    exit();
}
    ?>


<?php
// Proyecto/administrador/empleados_edita.php
require "funciones/conecta.php";
$con = conecta();


$id = $_REQUEST['id'];


$sql = "SELECT * FROM empleados WHERE id = $id AND eliminado = 0";
$res = $con->query($sql);
$row = $res->fetch_array();


$nombre    = $row['nombre'];
$apellidos = $row['apellidos'];
$correo    = $row['correo'];
$rol       = $row['rol'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Edicion de empleados</title>
    <script src="JS/jquery-3.3.1.min.js"></script>

    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .formulario { border: 1px solid #ccc; padding: 20px; width: 400px; background-color: #f9f9f9; }
        .fila { margin-bottom: 15px; }
        label { display: inline-block; width: 100px; font-weight: bold; }
        
        .error { color: red; font-weight: bold; background-color: #ffcccc; border: 1px solid red; padding: 10px; text-align: center; margin-top: 15px; }
        .error-inline { color: red; font-size: 13px; margin-left: 105px; display: block; margin-top: 5px; font-weight: bold; }
    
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

    <script>
       
        var correoOcupado = false;

       
        function verificarCorreo() {
            var correo = $("#correo").val();
            var id = $("#id").val(); 
            if (correo !== "") {
                $.ajax({
                    url: 'empleados_verifica_correo.php',
                    type: 'POST',
                    dataType: 'text',
                    data: { correo: correo },
                    success: function(res) {
                       
                        if ($.trim(res) == "1") {
                            $("#error_correo").html("El correo " + correo + " ya existe.");
                            correoOcupado = true; 
                            setTimeout(function(){ $("#error_correo").html(""); }, 5000);
                        } else {
                            $("#error_correo").html(""); 
                            correoOcupado = false; 
                        }
                    }
                });
            }
        }

        
        function validarAlta() {
            var nombre = $("#nombre").val();
            var apellidos = $("#apellidos").val();
            var correo = $("#correo").val();
            var pass = $("#pass").val();
            var rol = $("#rol").val();

            
            $("#mensaje").html("").removeClass("error");

           
            if (nombre == "" || apellidos == "" || correo == "" || rol == "0") {
                $("#mensaje").html("Faltan campos por llenar").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return; 
            }

           
            if (correoOcupado === true) {
                $("#mensaje").html("Fallo: El correo ya existe en la base de datos.").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return; 
            }

            
            document.formaAlta.submit();
        }
    </script>
</head>
<body>

    <h1>Panel de edicion del empleado:</h1>
    <div class="formulario">
        <form name="formaAlta" action="empleados_update.php" method="POST" enctype="multipart/form-data"> 
            <input type="hidden" id="id" name="id" value="<?php echo $id; ?>">

            <div class="fila">
                <label>Nombre:</label>
                <input type="text" id="nombre" name="nombre" value=" <?php echo $nombre;?> "> 
            </div>

            <div class="fila">
                <label>Apellidos:</label>
                <input type="text" id="apellidos" name="apellidos"value=" <?php echo $apellidos;?> ">
            </div>

            <div class="fila">
                <label>Correo:</label>
                <input type="email" id="correo" name="correo" onblur="verificarCorreo();"value=" <?php echo $correo;?> ">
                <div id="error_correo" class="error-inline"></div>
            </div>

            <div class="fila">
                <label>Password:</label>
                <input type="password" id="pass" name="pass" placeholder="opcional">
            </div>

            <div class="fila">
                <label>Rol:</label>
                <select id="rol" name="rol">
                    <option value="0">Selecciona</option>
                    <option value="1" <?php echo ($rol == 1) ? 'selected' : ''; ?> >Gerente</option>
                    <option value="2" <?php echo ($rol == 2) ? 'selected' : ''; ?> >Ejecutivo</option>
                </select>
            </div>

            <div class="fila">
            <label>Foto (opcional):</label>
            <input type="file" id="archivo" name="archivo" accept="image/*">
            <br>
            </div>

            <br>
            <input type="button" value="Salvar" onclick="validarAlta();">

        </form>

        <div id="mensaje"></div>
    </div>

        <br><br>
    <?php  
    echo ' <div class="regresar">';
    echo '  <a href="empleados_lista.php">Regresar al listado</a> ' ;
    echo ' </div>';
    ?>

</body>
</html>