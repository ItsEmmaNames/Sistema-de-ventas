<?php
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
    <title>Alta de Productos</title>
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
        var codigoOcupado = false;

        function verificarCodigo() {
            var codigo = $("#codigo").val();

            if (codigo !== "") {
                $.ajax({
                    url: 'productos_verifica_codigo.php', 
                    type: 'POST',
                    dataType: 'text',
                    data: { codigo: codigo },
                    success: function(res) {
                        if ($.trim(res) == "1") {
                            $("#error_codigo").html("El código " + codigo + " ya existe.");
                            codigoOcupado = true; 
                        } else {
                            $("#error_codigo").html(""); 
                            codigoOcupado = false; 
                        }
                    }
                });
            }
        }

        function validarAlta() {
            var nombre = $("#nombre").val();
            var codigo = $("#codigo").val();
            var descripcion = $("#descripcion").val();
            var costo = $("#costo").val();
            var stock = $("#stock").val();
            var archivo = $("#archivo").val();

            $("#mensaje").html("").removeClass("error");
            
            if (nombre == "" || codigo == "" || descripcion == "" || costo == "" || stock == "" || archivo == "") {
                $("#mensaje").html("Faltan campos por llenar (Agrega una foto)").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return;
            }

            if (codigoOcupado === true) {
                $("#mensaje").html("Fallo: El código ya existe en la base de datos.").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return; 
            }

            document.formaAlta.submit();
        }
    </script>
</head>
<body>

    <?php require "menu.php"; ?>

    <h1>Alta de productos</h1>
    <a href="productos_lista.php">Regresar al listado</a>
    <br><br>

    <div class="formulario">
        <form name="formaAlta" action="productos_salva.php" method="POST" enctype="multipart/form-data">
            
            <div class="fila">
                <label>Nombre:</label>
                <input type="text" id="nombre" name="nombre">
            </div>

            <div class="fila">
                <label>Código:</label>
                <input type="text" id="codigo" name="codigo" onblur="verificarCodigo();">
                <div id="error_codigo" class="error-inline"></div>
            </div>

            <div class="fila">
                <label>Descripción:</label>
                <textarea id="descripcion" name="descripcion" rows="3" style="width: 200px;"></textarea>
            </div>

            <div class="fila">
                <label>Costo ($):</label>
                <input type="number" step="0.01" id="costo" name="costo">
            </div>

            <div class="fila">
                <label>Stock:</label>
                <input type="number" id="stock" name="stock">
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