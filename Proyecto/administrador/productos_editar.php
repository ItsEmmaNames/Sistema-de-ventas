<?php 
    require "menu.php"; 

    if (!isset($_SESSION['idUser'])) {
        header("Location: index.php");
        exit();
    }

// Proyecto/administrador/productos_editar.php
require "funciones/conecta.php";
$con = conecta();

$id = $_REQUEST['id'];

$sql = "SELECT * FROM productos WHERE id = $id AND eliminado = 0";
$res = $con->query($sql);
$row = $res->fetch_array();

$nombre      = $row['nombre'];
$codigo      = $row['codigo'];
$descripcion = $row['descripcion'];
$costo       = $row['costo'];
$stock       = $row['stock'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Edición de productos</title>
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
        var codigoOcupado = false;

        function verificarCodigo() {
            var codigo = $("#codigo").val();
            var id = $("#id").val(); 

            if (codigo !== "") {
                $.ajax({
                    url: 'productos_verifica_codigo_edita.php',
                    type: 'POST',
                    dataType: 'text',
                    data: { codigo: codigo, id: id },
                    success: function(res) {
                        if ($.trim(res) == "1") {
                            $("#error_codigo").html("El código " + codigo + " ya existe.");
                            codigoOcupado = true; 
                            setTimeout(function(){ $("#error_codigo").html(""); }, 5000);
                        } else {
                            $("#error_codigo").html(""); 
                            codigoOcupado = false; 
                        }
                    }
                });
            }
        }
        
        function validarEdicion() {
            var nombre = $("#nombre").val();
            var codigo = $("#codigo").val();
            var descripcion = $("#descripcion").val();
            var costo = $("#costo").val();
            var stock = $("#stock").val();

            $("#mensaje").html("").removeClass("error");

            if (nombre == "" || codigo == "" || descripcion == "" || costo == "" || stock == "") {
                $("#mensaje").html("Faltan campos por llenar").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return; 
            }

            if (codigoOcupado === true) {
                $("#mensaje").html("Fallo: El código ya existe.").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return; 
            }

            document.formaEdita.submit();
        }
    </script>
</head>
<body>

    <h1>Panel de edicion del producto:</h1>
    
    <div class="formulario">
        <form name="formaEdita" action="productos_update.php" method="POST" enctype="multipart/form-data"> 
            
            <input type="hidden" id="id" name="id" value="<?php echo $id; ?>">

            <div class="fila">
                <label>Nombre:</label>
                <input type="text" id="nombre" name="nombre" value=" <?php echo $nombre; ?> "> 
            </div>

            <div class="fila">
                <label>Código:</label>
                <input type="text" id="codigo" name="codigo" onblur="verificarCodigo();" value=" <?php echo $codigo; ?> ">
                <div id="error_codigo" class="error-inline"></div>
            </div>

            <div class="fila">
                <label>Descripción:</label>
                <textarea id="descripcion" name="descripcion" rows="3" style="width: 200px;"><?php echo $descripcion; ?></textarea>
            </div>

            <div class="fila">
                <label>Costo:</label>
                <input type="number" step="0.01" id="costo" name="costo" value="<?php echo $costo; ?>">
            </div>

            <div class="fila">
                <label>Stock:</label>
                <input type="number" id="stock" name="stock" value="<?php echo $stock; ?>">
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
    echo '  <a href="productos_lista.php">Regresar al listado</a> ' ;
    echo ' </div>';
    ?>

</body>
</html>