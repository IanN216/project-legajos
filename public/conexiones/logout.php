<?php
require 'db.php';

session_start();

// Destruye todas las variables de sesión
$_SESSION = [];

// Destruye la sesión
session_destroy();

// Redirige al usuario a la página de inicio de sesión u otra página
header("Location: ../index.php");
exit;


?>