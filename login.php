<?php
    session_start();

    if (isset($_SESSION['usuario'])) {
         ?>
    <script>
            window.location.href = "index.php";
        </script>
        <?php
    }
    else {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Login</title>
            <link rel="stylesheet" href="estilos_login.css">
        </head>
        <body class="login-page">
            <div class="login-container">
                <h2>Login</h2>
                <form action= "actionlogin.php" method = "post"> 
                <input type="text" id="nombre" name="nombre" required placeholder="nombre">
                <input type="password" id="contrasena" name="contrasena" required placeholder="contraseña">
                <button type = "submit"> Iniciar sesión</button>
                </form> 
            </div>
        </body>
        </html>
        <?php
    }
?>