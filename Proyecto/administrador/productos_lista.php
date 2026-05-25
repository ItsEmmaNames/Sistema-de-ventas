<?php
session_start();
if (!isset($_SESSION['idUser'])) { header("Location: index.php"); exit(); }
require "funciones/conecta.php";
$con = conecta();

$sql = "SELECT * FROM productos WHERE eliminado = 0";
$res = $con->query($sql);
$num = $res->num_rows; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Productos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .btn-nuevo { display: inline-block; background-color: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
        .tabla-divs { display: flex; flex-direction: column; border: 1px solid #000; width: 100%; }
        .fila { display: flex; border-bottom: 1px solid #000; }
        .fila:last-child { border-bottom: none; }
        .encabezado { background-color: #333; color: white; font-weight: bold; }
        .celda { flex: 1; padding: 10px; border-right: 1px solid #ccc; text-align: center; word-break: break-all; }
        .celda:last-child { border-right: none; }
    </style>
    <script src="JS/jquery-3.3.1.min.js"></script>
    <script>
    function eliminaProducto(id) {
        if (confirm("¿Estás seguro de que quieres eliminar este producto?")) {
            $.ajax({
                url: 'productos_elimina.php', type: 'POST', dataType: 'text', data: { id: id },
                success: function(res) {
                    if ($.trim(res) == "1") { $("#fila" + id).hide(); } else { alert("Error al eliminar"); }
                }
            });
        }
    }   
    </script>
</head>
<body>
    <?php require "menu.php"; ?>
    <h1>Listado de productos (<?php echo $num; ?>)</h1>
    <a href="productos_alta.php" class="btn-nuevo">Crear nuevo registro</a>

    <div class="tabla-divs">
        <div class="fila encabezado">
            <div class="celda">ID</div>
            <div class="celda">Código</div>
            <div class="celda">Nombre</div>
            <div class="celda">Costo</div>
            <div class="celda">Stock</div>
            <div class="celda">Ver detalle *</div>
            <div class="celda">Editar *</div>
            <div class="celda">Eliminar *</div>
        </div>
        <?php
        while ($row = $res->fetch_array()) {
            $id = $row["id"];
            $codigo = $row["codigo"];
            $nombre = $row["nombre"];
            $costo = $row["costo"];
            $stock = $row["stock"];
            
            echo '<div class="fila" id="fila' . $id . '">';
            echo '  <div class="celda">' . $id . '</div>';
            echo '  <div class="celda">' . $codigo . '</div>';
            echo '  <div class="celda">' . $nombre . '</div>';
            echo '  <div class="celda">$' . $costo . '</div>';
            echo '  <div class="celda">' . $stock . '</div>';
            echo '  <div class="celda"> <a href="productos_detalle.php?id=' . $id . '">Ver detalle</a> </div>'; 
            echo '  <div class="celda"> <a href="productos_editar.php?id=' . $id . '">Editar</a> </div>'; 
            echo '  <div class="celda"> <a href="#" onclick="eliminaProducto(' . $id . '); return false;">Eliminar</a> </div>';
            echo '</div>'; 
        }
        ?>
    </div>
</body>
</html>