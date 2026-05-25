<?php
// login.php
session_start();

// Si hay sesion activa se regresa al inicio
if (isset($_SESSION['idCliente'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="administrador/JS/jquery-3.3.1.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,600;1,400&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Montserrat', sans-serif; margin: 0; background-color: #fff; color: #333; }
        
        
        header { background-color: #f9f3f4; padding: 20px 50px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eaeaea; }
        .logo { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: bold; color: #c5a365; text-decoration: none; letter-spacing: 2px; }
        nav a { text-decoration: none; color: #333; margin-left: 20px; font-weight: bold; font-size: 14px; text-transform: uppercase; }
        nav a:hover { color: #c5a365; }

       
        .login-seccion {
            max-width: 400px;
            margin: 80px auto;
            padding: 20px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
        }
        .login-seccion h2 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
            color: #222;
        }
        
        .fila { margin-bottom: 15px; }
        label { display: inline-block; width: 100px; font-weight: bold; font-size: 14px; }
        input[type="email"], input[type="password"] { 
            width: 250px; 
            padding: 6px; 
            border: 1px solid #ccc; 
            box-sizing: border-box; 
        }
        
        .btn-ingresar { 
            background-color: #c5a365; 
            color: white; 
            border: none; 
            padding: 10px 15px; 
            cursor: pointer; 
            font-weight: bold; 
            width: 100%;
            font-size: 14px;
            text-transform: uppercase;
            margin-top: 10px;
        }
        .btn-ingresar:hover { background-color: #a8884d; }

        .error { color: red; font-weight: bold; background-color: #ffcccc; border: 1px solid red; padding: 10px; text-align: center; margin-top: 15px; font-size: 14px; }

        /* FOOTER REUTILIZADO */
        footer { background-color: #333; color: #fff; text-align: center; padding: 20px; margin-top: 80px; font-size: 12px; }
    </style>

    <script>
        function validarLogin() {
            var correo = $("#correo").val();
            var pass = $("#pass").val();

            $("#mensaje").html("").removeClass("error");

            if (correo == "" || pass == "") {
                $("#mensaje").html("Faltan campos por llenar").addClass("error");
                setTimeout(function(){ $('#mensaje').html('').removeClass('error'); }, 5000);
                return;
            }

            document.formaLogin.submit();
        }
    </script>
</head>
<body>

    <header>
        <a href="index.php" class="logo">L'ARÔME</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="productos.php">Productos</a>
            <a href="contacto.php">Contacto</a>
            <a href="login.php">Login</a>
        </nav>
    </header>

    <div class="login-seccion">
        <h2>Iniciar Sesión</h2>
        
        <form name="formaLogin" action="login_valida.php" method="POST">
            <div class="fila">
                <label>Correo:</label>
                <input type="email" id="correo" name="correo">
            </div>

            <div class="fila">
                <label>Contraseña:</label>
                <input type="password" id="pass" name="pass">
            </div>

            <input type="button" class="btn-ingresar" value="Ingresar" onclick="validarLogin();">
        </form>

        <div id="mensaje">
            <?php if (isset($_GET['error']) && $_GET['error'] == 1) { ?>
                <div class="error">El correo o la contraseña son incorrectos.</div>
            <?php } ?>
        </div>
    </div>

    <footer>
        <p>Todos los derechos reservados 2026 | Términos y condiciones | Política de privacidad | Redes sociales</p>
    </footer>

</body>
</html>