<?php
// menu.php

// bloque de codigo para seguridad de la sesion
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nombreUser = isset($_SESSION['nombreUser']) ? $_SESSION['nombreUser'] : 'Invitado';
?>

<style>
    /* diseño reciclado */
    .menu-tabla {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #000;
        margin-bottom: 25px;
    }

    .menu-tabla td {
        background-color: #333;
        color: white;
        padding: 12px 10px;
        text-align: center;
        border: 1px solid #000;
        font-size: 15px;
    }

    .menu-tabla a {
        color: white;
        text-decoration: none;
        font-weight: bold;
        display: block; /* hace que toda la celda se pueda tocar*/
    }

    .menu-tabla a:hover {
        color: #90caf9; 
    }

    .celda-usuario {
        color: white;
        font-weight: bold;
        background-color: #444; 
    }
</style>

<table class="menu-tabla">
    <tr>
        <td><a href="bienvenido.php">INICIO</a></td>
        <td><a href="empleados_lista.php">EMPLEADOS</a></td>
        <td><a href="productos_lista.php">PRODUCTOS</a></td>
        <td><a href="clientes_lista.php">CLIENTES</a></td>
        <td><a href="promociones_lista.php">PROMOCIONES</a></td>
        <td><a href="pedidos_lista.php">PEDIDOS</a></td>
        <td class="celda-usuario">BIENVENIDO <?php echo strtoupper($nombreUser); ?></td>
        <td><a href="cerrar_sesion.php" style="color: #ffcccc;">CERRAR SESIÓN</a></td>
    </tr>
</table>