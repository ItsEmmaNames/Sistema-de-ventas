<?php 
require "menu.php"; 
if (!isset($_SESSION['idUser'])) {
    header("Location: index.php");
    exit();
}

require "funciones/conecta.php";
$con = conecta();

// Consulta juntando pedidos y clientes, solo los cerrados status = 1
$sql = "SELECT p.id, p.fecha, c.nombre, c.apellidos 
        FROM pedidos p 
        INNER JOIN clientes c ON p.id_cliente = c.id 
        WHERE p.status = 1 
        ORDER BY p.fecha DESC";
$res = $con->query($sql);
$num = $res->num_rows; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Pedidos Cerrados</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        
        
        .tabla-divs { display: flex; flex-direction: column; border: 1px solid #000; width: 100%; }
        .fila { display: flex; border-bottom: 1px solid #000; }
        .fila:last-child { border-bottom: none; }
        .encabezado { background-color: #333; color: white; font-weight: bold; }
        .celda { flex: 1; padding: 10px; border-right: 1px solid #ccc; text-align: center; word-break: break-all; }
        .celda:last-child { border-right: none; }
    </style>
</head>
<body>

    <h1>Listado de Pedidos Cerrados (<?php echo $num; ?>)</h1>
    <br>

    <div class="tabla-divs">
        <div class="fila encabezado">
            <div class="celda">ID Pedido</div>
            <div class="celda">Cliente</div>
            <div class="celda">Fecha del Pedido</div>
            <div class="celda">Acción *</div>
        </div>

        <?php
        while ($row = $res->fetch_array()) {
            $id = $row["id"];
            $cliente = $row["nombre"] . ' ' . $row["apellidos"];
            $fecha = $row["fecha"];
            
            echo '<div class="fila">'; 
            echo '  <div class="celda">' . $id . '</div>';
            echo '  <div class="celda">' . $cliente . '</div>';
            echo '  <div class="celda">' . $fecha . '</div>';
            echo '  <div class="celda"> <a href="pedidos_detalle.php?id=' . $id . '">Ver detalle</a> </div>'; 
            echo '</div>'; 
        }
        ?>
    </div>

</body>
</html>