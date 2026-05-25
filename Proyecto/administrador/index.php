<?php
//codigo para la seguridad
session_start();
if (isset($_SESSION['idUser'])) {
    header("Location: bienvenido.php");
    exit();
}
?> 

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login </title>
    <script src="JS/jquery-3.3.1.min.js"></script>

    <style> /*diseño no propio*/
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /*famila de fuentes utiles*/
            background-color: #e9ecef; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; /* Centra la tarjeta verticalmente */
            margin: 0;
        }
        
        .login-box {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); /* para meter sombra*/
            width: 320px;
            text-align: center;
        }

        .login-box h2 { color: #343a40; margin-bottom: 20px; }
        .login-box input[type="text"], .login-box input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ced4da;
            border-radius: 5px;
            box-sizing: border-box; /* evita que el padding rompa el ancho */
        }

        .btn-entrar {
            width: 100%;
            padding: 12px;
            background-color: #007bff; 
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 15px;
        }
        .btn-entrar:hover { background-color: #0056b3; }

        .error { color: #dc3545; font-size: 14px; margin-top: 15px; font-weight: bold; }
    </style>

    <script>
        function hacerLogin() {
            var correo = $("#correo").val();
            var pass = $("#pass").val();
            
            $("#mensaje").html(""); // para limpiar errores anteriores

            // Validar campos vacíos
            if (correo === "" || pass === "") {
                $("#mensaje").html("Llena todos los campos");
                setTimeout(function(){ $("#mensaje").html(""); }, 5000);
                return;
            }

            // funcion ajax
            $.ajax({
                url: 'valida_usuario.php',
                type: 'POST',
                dataType: 'text',
                data: { correo: correo, pass: pass },
                success: function(respuesta) {
                    if ($.trim(respuesta) == "1") {
                        
                        window.location.href = 'bienvenido.php';
                    } else {
                        
                        $("#mensaje").html("Datos incorrectos");
                        setTimeout(function(){ $("#mensaje").html(""); }, 5000);
                    }
                }
            });
        }
    </script>
</head>
<body>

    <div class="login-box">
        <h2>Iniciar sesion</h2>
        <form name="formaLogin">
            <input type="text" id="correo" name="correo" placeholder="Correo electrónico">
            <input type="password" id="pass" name="pass" placeholder="Contraseña">
            
            <input type="button" class="btn-entrar" value="Ingresar" onclick="hacerLogin();">
        </form>
        <div id="mensaje" class="error"></div>
    </div>

</body>
</html>