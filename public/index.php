
 
    
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Inicio de Sesión</title>
    <link rel="stylesheet" href="asset/css/form.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,700;1,500&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container roboto-regular">
        <div class="login-box">
            <h1 class="roboto-bold">Iniciar Sesión</h1>
            <div class="logo">
                <img src="asset/images/ISFD_logo.png" alt="logo isfd">
            </div>
            <form action="conexiones/login.php" method="post">
                <label for="usuario">usuario</label>
                <input type="text" id="usuario" name="usuario" required>
                <label for="contrasena">contraseña</label>
                <input type="password" id="contrasena" name="contrasena" required>
                <div>
                    <button class="btn-foot" type="submit">Entrar</button>
                    <!-- <button class="btn-foot" type="button" onclick="window.location.href='pagina_principal.php';">Entrar</button> -->
                    <button class="btn-foot" type="button" onclick="window.location.href='registro.php';">Registrarse</button>
                </div>
            </form>
                <!-- <a href="registro.html">
                    <button class="login-button" type="button">Registro</button>
                </a> -->
            </div>
    </div> 
</body>
</html>