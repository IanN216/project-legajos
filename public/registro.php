<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro</title>
    <link rel="stylesheet" href="asset/css/form.css">
</head>
<body>

    <div class="container roboto-regular">
        <div class="register-box">
            <h1>Registrarse</h1>
            <form action="conexiones/register.php" method="post">
                <label for="nombre">DNI</label>
                <input type="number" id="dni" name="dni" required>
                <label for="nombre">Nombre y apellido</label>
                <input type="text" id="nombre" name="nombre" required>
                <label for="correo">Ingrese correo</label>
                <input type="email" id="correo" name="correo" required>
                <label for="contrasena-reg">Contraseña</label>
                <input type="password" id="contrasena-reg" name="contrasena-reg" required>
                <label for="confirmar-contrasena">Confirmar contraseña</label>
                <input type="password" id="confirmar-contrasena" name="confirmar-contrasena" required>
                <div>
                <button type="submit" class="btn-foot">Crear usuario</button>
                    <button type="button" class="btn-foot" onclick="window.location.href='index.php'">Volver</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
