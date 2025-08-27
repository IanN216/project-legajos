<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,700;1,500&display=swap" rel="stylesheet">

<header id="main-header">
    <div class="logo">
        <a href= "pagina_principal.php"><img src="asset/images/ISFD_logo.png" alt="Logo"></a>
    </div>
    <h1 id="titulo" class="roboto-bold">INSTITUTO SUPERIOR DE FORMACIÓN DOCENTE</h1>
    <nav>
    <ul class="roboto-regular">
        <!-- <li id="nav-profile"> -->
            <img id="user-img" src="asset/images/user.png" alt="user-profile">
        <!-- </li> -->
        <li id="nav-profile">
            <a href="perfil.php">
                <!-- Mostrar el nombre del usuario y el rol -->
                <?php
                    session_start(); // Asegúrate de iniciar la sesión
                    if (isset($_SESSION['nombre']) && isset($_SESSION['role'])) {
                            echo htmlspecialchars($_SESSION['role']) . "<br>"; //mostrar nombre
                        echo " " . htmlspecialchars($_SESSION['nombre']); // Mostrar rol
                        } else {
                            echo 'Usuario no disponible';
                                }
                    ?>
            </a>
        </li>
        <br><br>
        <li>
            <div class="dropdown">
                <button class="dropbtn">...</button>
                <div class="dropdown-content">
                    <a href="conexiones/logout.php">Cerrar Sesión</a>                        
                </div>
            </div>  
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
    margin: -8px;
    padding: 0px;
    background: rgb(0,0,0);
    background: linear-gradient(90deg, rgba(0,0,0,1) 1%, rgba(37,55,69,1) 78%, rgba(70,77,138,1) 253745%);
    color: #ccd0cf;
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
    margin-right: 30px;
}
#main-header nav ul li {
    padding: 4px;
    margin: 0px 10px;
    background-color:#11212d;
    border-radius: 7%;
    box-shadow: rgba(28, 28, 28,1) 3px 3px 1px 3px; 
    align-items: center;
}
#user-img {
    align-self: center;
    height: 45px;
    width: 45px;
}

#main-header nav ul li a {
    font-size: 1.5em;
    display: block;
    padding: 10px;
    text-decoration: none;
    color: #ccd0cf;
}
/* Style The Dropdown Button */
.dropbtn {
    background-color:rgba(76,175,80,0);
    color: white;
    font-size: 35px;
    border: none;
    cursor: pointer;
}

/* The container <div> - needed to position the dropdown content */
.dropdown {
  position: relative;
  display: inline-block;
}

/* Dropdown Content (Hidden by Default) */
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #11212d;
  /* min-width: 30px; */
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
  font-size: smaller;
}

/* Links inside the dropdown */
.dropdown-content a {
  /* padding: 12px 16px; */
  text-decoration: none;
  display: block;
}

/* Change color of dropdown links on hover */
.dropdown-content a:hover {background-color: #253745; box-shadow: 0px 2px 16px 0px #ccd0cf;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {display: block;}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {color:white;}

/* Estilos responsivos */
/*para tabletas*/
@media (max-width: 768px) {
    #main-header {
        flex-direction: column;
        align-items: center;
        padding: 10px;
        font-size: 1em;
    }
    #main-header .logo {
        max-width: 120px;
    }
    #main-header .logo img {
        height: 80px;
    }
    #main-header nav {
        width: 100%;
        justify-content: center;
    }
    #main-header nav ul {
        flex-direction: row;
        align-items: center;
        justify-items:20px;
        width: 40%;
    }
    #main-header nav ul li {
        margin: 20px;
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
    .dropbtn {
        margin-top: -20px;
    }
}
</style>