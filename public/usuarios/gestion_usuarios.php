<?php 
    include 'crud_usuarios.php';
    // include '../../public/header.php';
        // Obtener los roles para el formulario
$roles = obtenerRoles($pdo);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,700;1,500&display=swap" rel="stylesheet">
</head>
<body>



<header id="main-header">
        <div class="logo">
            <a href= "../pagina_principal.php"><img src="../asset/images/ISFD_logo.png" alt="Logo"></a>
        </div>
        <h1 id="titulo" class="roboto-bold">INSTITUTO SUPERIOR DE FORMACIÓN DOCENTE</h1>
        <nav>
        <ul class="roboto-regular">
            <li id="nav-profile">
                <a href="perfil.php">
                    <!-- Mostrar el nombre del usuario y el rol -->
                    <?php
                        session_start(); // Asegúrate de iniciar la sesión
                        if (isset($_SESSION['nombre']) && isset($_SESSION['role'])) {
                             echo "Bienvenido: " . htmlspecialchars($_SESSION['nombre']) . "<br>";
                            echo "Rol: " . htmlspecialchars($_SESSION['role']); // Mostrar el nombre del rol
                            } else {
                                echo 'Usuario no disponible';
                                    }
                        ?>
                </a>
            </li>
            <br><br>
            <li id="nav-profile">
                <a href="../conexiones/logout.php">Cerrar Sesión</a>
            </li>
        </ul>
        </nav>
</header>
<style>
    /* Estilos para la cabecera */
    .roboto-regular {
        font-family: "Roboto", sans-serif;
        font-weight: 400;
        font-style: normal;
    }
    .roboto-bold {
        font-family: "Roboto", sans-serif;
        font-weight: 700;
        font-style: normal;
    }
    #main-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        background: rgb(57,110,82);
        background: linear-gradient(29deg, rgba(57,110,82,1) 0%, rgba(87,149,99,1) 19%, rgba(142,215,106,1) 41%, rgba(189,237,111,1) 69%, rgba(221,255,165,1) 90%);
        color: rgb(44, 44, 44);
        flex-wrap: wrap;
    }
    #main-header .logo {
        max-width: 150px; /* ajusta el ancho máximo del logo */
        height: auto;
        margin: 5px;
    }
    #main-header .logo img {
        height: 100px;
        display: block;
    }

    #titulo {
        font-size: 1.2em;
        text-align: left;
        margin: 0;
        padding: 10px;
        flex: 1;
    }

    /* Navegación de cabecera derecha */
    #main-header nav {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
    }
    #main-header nav ul {
        display: flex;
        padding: 0;
        margin: 0;
        list-style: none;
        flex-wrap: wrap;
    }
    #main-header nav ul li {
        padding: 4px;
        margin: 0px 10px;
        background-color:rgba(76,175,80,0.5);
        border-radius: 7%;
        box-shadow: rgba(28, 28, 28,1) 3px 3px 1px 3px; 
    }
    #main-header nav ul li a {
        font-size: 1.5em;
        display: block;
        padding: 10px;
        text-decoration: none;
        color: rgb(24, 24, 24);
    }

    /* Estilos responsivos */
    /*para tabletas*/
@media (max-width: 768px) {
    #main-header {
        flex-direction: column;
        align-items: center;
        padding: 10px;
    }
    #main-header .logo {
        max-width: 120px;
    }
    #main-header .logo img {
        height: 80px;
    }
    #titulo {
        font-size: 1em;
    }
    #main-header nav {
        width: 100%;
        justify-content: center;
    }
    #main-header nav ul {
        flex-direction: column;
        align-items: center;
        width: 100%;
    }
    #main-header nav ul li {
        margin: 5px 0;
    }
    #main-header nav ul li a {
        font-size: 0.9em;
        padding: 5px;
    }
}
/*para celulares*/
@media (max-width: 480px) {
    #main-header .logo {
        max-width: 100px;
    }
    #main-header .logo img {
        height: 60px;
    }
    #titulo {
        font-size: 0.9em;
    }
    #main-header nav ul li a {
        font-size: 0.8em;
    }
}
</style>



<h2 class="roboto-bold">Crear Usuario</h2>
<form id="crearUsuarioForm" method="POST" class="roboto-regular">
    <input type="number" name="dni" placeholder="DNI" required>
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <input type="email" name="email" placeholder="Email" required>

     <!-- Modificar el campo de selección de roles -->
     <select name="role_id" required>
        <option value="">Seleccionar rol</option>
        <?php foreach ($roles as $rol): ?>
            <option value="<?php echo $rol['id_role']; ?>"><?php echo $rol['role']; ?></option>
        <?php endforeach; ?>
    </select>
    <!-- <input type="number" name="role_id" placeholder="ID Rol" required> -->
    <button type="submit" name="crear">Crear</button>
    <button type="button" id="limpiarFormulario">Limpiar</button> <!-- Botón de limpiar -->
</form>

<div id="mensaje"></div> <!-- Mensajes de éxito o error -->

<h2 class="roboto-bold">Lista de Usuarios</h2>
<div id="listaUsuarios"  class="roboto-regular">
    <!-- Aquí se cargarán los usuarios dinámicamente -->
</div>


</body>
</html>