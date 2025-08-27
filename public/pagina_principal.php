<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link rel="stylesheet" href="asset/css/pagina_principal.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,700;1,500&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?><!--enlaza con el encabezado-->
    <div class="main-content roboto-bold">
        <div id="item3"></div>
        <div id="item1"></div>
        <div id="item4"></div>
        <div id="item2"></div>
        <div id="item5">
            <?php if ($_SESSION['role'] == 'Evaluador' || $_SESSION['role'] == 'Profesor' || $_SESSION['role'] == 'Rector' || $_SESSION['role'] == 'Administrador') { ?>
                <a href="formulario2.php" id="btn1">Subir archivos</a>
            <?php } ?>
        </div>
        <div id="item7">
            <?php if ($_SESSION['role'] == 'Evaluador'|| $_SESSION['role'] == 'Administrador') { ?>
                <a href="usuarios/obtener_usuarios.php" class="roboto-regular" id="btn3">Ver postulantes</a>
            <?php } ?>
        </div>
        <div id="item6">
            <?php if ($_SESSION['role'] == 'Administrador') { ?>
                <a href="usuarios/gestion_usuarioAdmin.php" class="roboto-regular" id="btn2">Administrador</a>
            <?php } ?>
            <?php if ($_SESSION['role'] == 'Rector') { ?>
                <a href="grud.php" class="roboto-regular" id="btn2">Rectoría</a>
            <?php } ?>
        </div>
    </div>
</body>
</html>

