<?php
session_start();
if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta de Clientes</title>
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
        var correoOcupado = false;
        function verificarCorreo() {
            var correo = $("#correo").val();
            if (correo !== "") {
                $.ajax({
                    url: 'clientes_verifica_correo.php', type: 'POST', dataType: 'text', data: { correo: correo },
                    success: function(res) {
                        if ($.trim(res) == "1") {
                            $("#error_correo").html("El correo ya existe.");
                            correoOcupado = true;
                        } else {
                            $("#error_correo").html(""); correoOcupado = false;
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
            var telefono = $("#telefono").val(); 

            $("#mensaje").html("").removeClass("error");

            
            if (nombre == "" || apellidos == "" || correo == "" || pass == "" || telefono == "") {
                $("#mensaje").html("Faltan campos por llenar").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return;
            }
            if (correoOcupado === true) {
                $("#mensaje").html("Fallo: El correo ya existe.").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return;
            }

            document.formaAlta.submit();
        }
    </script>
</head>
<body>
    <?php require "menu.php"; ?>
    <h1>Alta de clientes</h1>
    <a href="clientes_lista.php">Regresar al listado</a><br><br>

    <div class="formulario">
        <form name="formaAlta" action="clientes_salva.php" method="POST">
            <div class="fila"><label>Nombre:</label><input type="text" id="nombre" name="nombre"></div>
            <div class="fila"><label>Apellidos:</label><input type="text" id="apellidos" name="apellidos"></div>
            <div class="fila"><label>Correo:</label><input type="email" id="correo" name="correo" onblur="verificarCorreo();">
                <div id="error_correo" class="error-inline"></div>
            </div>
            <div class="fila"><label>Password:</label><input type="password" id="pass" name="pass"></div>
            <div class="fila"><label>Teléfono:</label><input type="text" id="telefono" name="telefono"></div>
  
            <br><input type="button" value="Salvar" onclick="validarAlta();">
        </form>
        <div id="mensaje"></div>
    </div>
</body>
</html>