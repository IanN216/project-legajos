<?php


session_start();
require 'db.php'; // Asegúrate de que se conecta correctamente a la base de datos

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['usuario'];
    $password = $_POST['contrasena'];

    // Busca el usuario en la base de datos, incluyendo el nombre del rol
    $query = $pdo->prepare("
        SELECT u.*, r.role AS nombre_rol
        FROM usuarios u
        JOIN roles r ON u.role_id = r.id_role
        WHERE u.email = :email
    ");
    $query->execute(['email' => $email]);
    $usuario = $query->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($password, $usuario['password'])) {
        // Guarda el ID, nombre y rol del usuario en la sesión
        $_SESSION['id_usuario'] = $usuario['id_usuario']; 
        $_SESSION['role'] = $usuario['nombre_rol']; // Aquí se supone que 'role' es el nombre del rol
        $_SESSION['nombre'] = $usuario['nombre'];
       

        // Ahora obtenemos el id_legajo asociado a ese usuario
        $sql = "SELECT id_legajo FROM legajos WHERE usuario_id = :id_usuario";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id_usuario', $usuario['id_usuario']);
        $stmt->execute();
        $legajo = $stmt->fetch(PDO::FETCH_ASSOC);

        // Depurar el resultado de la consulta
        if ($legajo) {
            $_SESSION['id_legajo'] = $legajo['id_legajo'];
        } else {
            die("Error: No se encontró el legajo del usuario en sesión.");
        }
      
        // Redirige a la página principal
        header('Location: ../pagina_principal.php');
        exit(); // Detén la ejecución aquí
    } else {
        die("Error: Usuario o contraseña incorrectos.");
    }
}



?>
