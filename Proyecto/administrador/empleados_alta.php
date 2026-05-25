<?php 
    require "menu.php"; 

    //session_start();
if (!isset($_SESSION['idUser'])) {
    header("Location: index.php");
    exit();
}
    ?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta de empleados</title>
    <script src="JS/jquery-3.3.1.min.js"></script>

    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .formulario { border: 1px solid #ccc; padding: 20px; width: 400px; background-color: #f9f9f9; }
        .fila { margin-bottom: 15px; }
        label { display: inline-block; width: 100px; font-weight: bold; }
        
        .error { color: red; font-weight: bold; background-color: #ffcccc; border: 1px solid red; padding: 10px; text-align: center; margin-top: 15px; }
        .error-inline { color: red; font-size: 13px; margin-left: 105px; display: block; margin-top: 5px; font-weight: bold; }
    </style>

    <script>
        // Bandera global
        var correoOcupado = false;

        // FUNCIÓN 1: Verifica el correo en la BD
        function verificarCorreo() {
            var correo = $("#correo").val();

            if (correo !== "") {
                $.ajax({
                    url: 'empleados_verifica_correo.php',
                    type: 'POST',
                    dataType: 'text',
                    data: { correo: correo },
                    success: function(res) {
                        // Usamos $.trim para evitar que espacios invisibles rompan la validación
                        if ($.trim(res) == "1") {
                            $("#error_correo").html("El correo " + correo + " ya existe.");
                            correoOcupado = true; // Candado cerrado
                            setTimeout(function(){ $("#error_correo").html(""); }, 5000);
                        } else {
                            $("#error_correo").html(""); 
                            correoOcupado = false; // Candado abierto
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
            var archivo = $("#archivo").val(); //para la foto

            
            $("#mensaje").html("").removeClass("error");

           
            if (nombre == "" || apellidos == "" || correo == "" || pass == "" || rol == "0" || archivo == "") {
                $("#mensaje").html("Faltan campos por llenar (Agrega una foto)").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return; // EL RETURN ES VITAL: Detiene la función aquí mismo
            }

           
            if (correoOcupado === true) {
                $("#mensaje").html("Fallo: El correo ya existe en la base de datos.").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return; // Detiene la función
            }

            
            document.formaAlta.submit();
        }
    </script>
</head>
<body>

    <h1>Alta de empleados</h1>
    <a href="empleados_lista.php">Regresar al listado</a>
    <br><br>

    <div class="formulario">
        <form name="formaAlta" action="empleados_salva.php" method="POST" enctype="multipart/form-data">
            
            <div class="fila">
                <label>Nombre:</label>
                <input type="text" id="nombre" name="nombre">
            </div>

            <div class="fila">
                <label>Apellidos:</label>
                <input type="text" id="apellidos" name="apellidos">
            </div>

            <div class="fila">
                <label>Correo:</label>
                <input type="email" id="correo" name="correo" onblur="verificarCorreo();">
                <div id="error_correo" class="error-inline"></div>
            </div>

            <div class="fila">
                <label>Password:</label>
                <input type="password" id="pass" name="pass">
            </div>

            <div class="fila">
                <label>Rol:</label>
                <select id="rol" name="rol">
                    <option value="0">Selecciona</option>
                    <option value="1">Gerente</option>
                    <option value="2">Ejecutivo</option>
                </select>
            </div>

             <div class="fila">
                <label>Foto: </label>
                  <br>
                <input type="file" id="archivo" name="archivo"><br><br>
            </div>

            <br>
            <input type="button" value="Salvar" onclick="validarAlta();">


        </form>

       
   

        <div id="mensaje"></div>
    </div>

</body>
</html>