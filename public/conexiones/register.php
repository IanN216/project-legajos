<?php
require 'db.php';
 require '../usuarios/crud_usuarios.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturar valores del formulario
    $dni = $_POST['dni']; 
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena-reg'];
    $confirmar_contrasena = $_POST['confirmar-contrasena'];

    // Asignar el rol predeterminado (por ejemplo, "Usuario" con role_id = 1)
    $role_id_predeterminado = 1; // Ajusta este valor según el ID del rol "Usuario" en tu tabla `roles`

    // Verificar que las contraseñas coincidan
    if ($contrasena !== $confirmar_contrasena) {
        die('Las contraseñas no coinciden.');
    }

    // Verifica si el email ya existe
    if (emailExistente($pdo, $correo)) {
            echo "El email ya está en uso"; // Puedes devolver esta respuesta al frontend
            return false; // Detener la ejecución si el email ya está en uso
        }

    // Encriptar la contraseña
    $hashed_password = password_hash($contrasena, PASSWORD_DEFAULT);

    try {
        // Empezar una transacción para asegurarse de que tanto el usuario como el legajo se insertan correctamente
        $pdo->beginTransaction();

        // Paso 1: Insertar el nuevo usuario en la tabla usuarios
        $sql_usuario = "INSERT INTO usuarios (dni, nombre, email, password, role_id) 
                        VALUES (:dni, :nombre, :correo, :password, :role_id)";
        $stmt_usuario = $pdo->prepare($sql_usuario);
        $stmt_usuario->execute([
            ':dni' => $dni,
            ':nombre' => $nombre,
            ':correo' => $correo,
            ':password' => $hashed_password,
            ':role_id' => $role_id_predeterminado
        ]);

        // Obtener el ID del usuario insertado
        $usuario_id = $pdo->lastInsertId();

        // Paso 2: Crear un nuevo legajo para el usuario
        $sql_legajo = "INSERT INTO legajos (fecha, usuario_id) 
                       VALUES (:fecha, :usuario_id)";
        $stmt_legajo = $pdo->prepare($sql_legajo);
        $stmt_legajo->execute([
            ':fecha' => date('Y-m-d'), // Fecha actual
            ':usuario_id' => $usuario_id
        ]);

        // Confirmar la transacción
        $pdo->commit();

        echo 'Usuario registrado con éxito';
        
        // Redirigir al index
        header("Location: ../index.php");
        exit();

    } catch (PDOException $e) {
        // Si ocurre algún error, revertimos la transacción
        $pdo->rollBack();
        if ($e->getCode() == 23000) {
            echo 'El correo ya está registrado';
        } else {
            echo 'Error al registrar el usuario: ' . $e->getMessage();
        }
    }
}

?>



