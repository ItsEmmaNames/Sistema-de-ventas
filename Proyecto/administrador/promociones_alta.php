<?php
//promociones_alta.php
session_start();
if (!isset($_SESSION['idUser'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta de Promociones</title>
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
        function validarAlta() {
            var nombre = $("#nombre").val();
            var archivo = $("#archivo").val();

            $("#mensaje").html("").removeClass("error");

            if (nombre == "" || archivo == "") {
                $("#mensaje").html("Faltan campos por llenar (Agrega una foto)").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return;
            }
            document.formaAlta.submit();
        }
    </script>
</head>
<body>

    <?php require "menu.php"; ?>

    <h1>Alta de promociones</h1>
    <a href="promociones_lista.php">Regresar al listado</a>
    <br><br>

    <div class="formulario">
        <form name="formaAlta" action="promociones_salva.php" method="POST" enctype="multipart/form-data">
            
            <div class="fila">
                <label>Nombre:</label>
                <input type="text" id="nombre" name="nombre">
            </div>

            <div class="fila">
                <label>Foto:</label>
                <br>
                <input type="file" id="archivo" name="archivo" accept="image/*"><br><br>
            </div>

            <br>
            <input type="button" value="Salvar" onclick="validarAlta();">

        </form>
        <div id="mensaje"></div>
    </div>

</body>
</html>