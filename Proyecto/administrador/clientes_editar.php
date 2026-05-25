<?php 
    require "menu.php"; 
    if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }
    require "funciones/conecta.php";
    $con = conecta();

    $id = $_REQUEST['id'];
    $sql = "SELECT * FROM clientes WHERE id = $id AND eliminado = 0";
    $res = $con->query($sql);
    $row = $res->fetch_array();

    $nombre    = $row['nombre'];
    $apellidos = $row['apellidos'];
    $correo    = $row['correo'];
    $telefono  = $row['telefono']; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Edición de clientes</title>
    <script src="JS/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .formulario { border: 1px solid #ccc; padding: 20px; width: 400px; background-color: #f9f9f9; }
        .fila { margin-bottom: 15px; }
        label { display: inline-block; width: 100px; font-weight: bold; }
        .error { color: red; font-weight: bold; background-color: #ffcccc; border: 1px solid red; padding: 10px; text-align: center; margin-top: 15px; }
        .error-inline { color: red; font-size: 13px; margin-left: 105px; display: block; margin-top: 5px; font-weight: bold; }
        .regresar { display: inline-block; background-color: #a6ccf1ab; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
    </style> 
    <script>
        var correoOcupado = false;
        function verificarCorreo() {
            var correo = $("#correo").val();
            var id = $("#id").val(); 
            if (correo !== "") {
                $.ajax({
                    url: 'clientes_verifica_correo_edita.php', type: 'POST', dataType: 'text', data: { correo: correo, id: id },
                    success: function(res) {
                        if ($.trim(res) == "1") {
                            $("#error_correo").html("El correo ya existe.");
                            correoOcupado = true; 
                            setTimeout(function(){ $("#error_correo").html(""); }, 5000);
                        } else {
                            $("#error_correo").html(""); correoOcupado = false; 
                        }
                    }
                });
            }
        }

        function validarEdicion() {
            var nombre = $("#nombre").val();
            var apellidos = $("#apellidos").val();
            var correo = $("#correo").val();
            var telefono = $("#telefono").val(); 

            $("#mensaje").html("").removeClass("error");

          
            if (nombre == "" || apellidos == "" || correo == "" || telefono == "") {
                $("#mensaje").html("Faltan campos por llenar").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return; 
            }
            if (correoOcupado === true) {
                $("#mensaje").html("Fallo: El correo ya existe.").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return; 
            }
            document.formaEdita.submit();
        }
    </script>
</head>
<body>
    <h1>Panel de edición del cliente:</h1>
    <div class="formulario">
        <form name="formaEdita" action="clientes_update.php" method="POST"> 
            <input type="hidden" id="id" name="id" value="<?php echo $id; ?>">
            <div class="fila"><label>Nombre:</label><input type="text" id="nombre" name="nombre" value="<?php echo $nombre; ?>"></div>
            <div class="fila"><label>Apellidos:</label><input type="text" id="apellidos" name="apellidos" value="<?php echo $apellidos; ?>"></div>
            <div class="fila"><label>Correo:</label><input type="email" id="correo" name="correo" onblur="verificarCorreo();" value="<?php echo $correo; ?>">
                <div id="error_correo" class="error-inline"></div>
            </div>
            <div class="fila"><label>Password:</label><input type="password" id="pass" name="pass" placeholder="opcional"></div>
            <div class="fila"><label>Teléfono:</label><input type="text" id="telefono" name="telefono" value="<?php echo $telefono; ?>"></div>
            
            <br><input type="button" value="Salvar" onclick="validarEdicion();">
        </form>
        <div id="mensaje"></div>
    </div>
    <br><br>
    <div class="regresar"><a href="clientes_lista.php">Regresar al listado</a></div>
</body>
</html>