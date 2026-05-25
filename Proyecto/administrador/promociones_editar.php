<?php 
//promociones_editar.php
    require "menu.php"; 
    if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }
    require "funciones/conecta.php";
    $con = conecta();
    $id = $_REQUEST['id'];

    $sql = "SELECT * FROM promociones WHERE id = $id AND eliminado = 0";
    $res = $con->query($sql);
    $row = $res->fetch_array();
    
    $nombre = $row['nombre'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Edición de Promociones</title>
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
        function validarEdicion() {
            var nombre = $("#nombre").val();

            $("#mensaje").html("").removeClass("error");

            if (nombre == "") {
                $("#mensaje").html("Faltan campos por llenar").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return; 
            }
            document.formaEdita.submit();
        }
    </script>
</head>
<body>

    <h1>Panel de edición de la promoción:</h1>
    
    <div class="formulario">
        <form name="formaEdita" action="promociones_update.php" method="POST" enctype="multipart/form-data"> 
            <input type="hidden" id="id" name="id" value="<?php echo $id; ?>">
            
            <div class="fila">
                <label>Nombre:</label>
                <input type="text" id="nombre" name="nombre" value=" <?php echo $nombre; ?> "> 
            </div>

            <div class="fila">
                <label>Foto (opcional):</label>
                <input type="file" id="archivo" name="archivo" accept="image/*">
                <br>
            </div>

            <br>
            <input type="button" value="Salvar" onclick="validarEdicion();">
        </form>
        <div id="mensaje"></div>
    </div>

    <br><br>

    <?php  
    echo ' <div class="regresar">';
    echo '  <a href="promociones_lista.php">Regresar al listado</a> ' ;
    echo ' </div>';
    ?>

</body>
</html>