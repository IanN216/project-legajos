<?php
require __DIR__.'/../conexiones/db.php';

function obtenerLegajoId($pdo, $usuario_id) {
    $sql = "SELECT id_legajo FROM legajos WHERE usuario_id = :usuario_id LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
    $stmt->execute();
    $legajo_id = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return $legajo_id ? $legajo_id['id_legajo'] : null;

    $pdo = null;
}

function obtenerDocumentos($pdo, $legajo_id = null) {
    $sql = "SELECT d.id_doc, td.nombre AS tipo_documento, d.descripcion, d.legajo_id, d.entidad, d.nombre_archivo, d.extension_archivo
            FROM documentos d
            INNER JOIN tipos_documentos td ON d.tipo_doc_id = td.id_tipo_doc";
    
    if ($legajo_id !== null) {
        $sql .= " WHERE d.legajo_id = :legajo_id";
    }

    $stmt = $pdo->prepare($sql);
    if ($legajo_id !== null) {
        $stmt->bindParam(':legajo_id', $legajo_id, PDO::PARAM_INT);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);

    $pdo = null;

}

// Función para obtener los roles desde la base de datos
function obtenerRoles($pdo) {
    $sql = "SELECT * FROM roles";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna todos los roles como un array asociativo


    $pdo = null;

}

function obtenerLegajos($pdo){
    $sql = "SELECT * FROM legajos";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);

    $pdo = null;

}

function obtenerTiposLegajos($pdo){
    $sql = "SELECT * FROM tipos_legajos";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);

    $pdo = null;
}

function obtenerTiposDocumentos($pdo){
    $sql = "SELECT * FROM tipos_documentos";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);

    $pdo = null;

}

function obtenerUsuariosAdmin($pdo) {
    $sql = "SELECT * FROM usuarios";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerUsuarios($pdo, $buscador) {
    $sql = "SELECT * FROM usuarios ";
    $condiciones = "WHERE dni = :buscador  OR nombre LIKE :like" ;
    if(isset($buscador)){
        $like = "%{$buscador}%";
        $sql.= $condiciones;
    }
    
    $stmt = $pdo->prepare($sql);

    if(isset($buscador)){
        $stmt->bindParam(':buscador', $buscador);
        $stmt->bindParam(':like', $like);

    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);

    $pdo = null;

}

// Función para verificar si el email ya existe
function emailExistente($pdo, $email) {
    $sql = "SELECT COUNT(*) FROM usuarios WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    // Retorna true si el email ya existe, de lo contrario false
    return $stmt->fetchColumn() > 0;

    $pdo = null;

}

// // Crear un nuevo usuario
function crearUsuario($pdo,$dni, $nombre, $password, $email, $role_id) {
    
    // Verifica si el email ya existe
    if (emailExistente($pdo, $email)) {
        echo "El email ya está en uso"; // Puedes devolver esta respuesta al frontend
        return false; // Detener la ejecución si el email ya está en uso
    }

//     // Hash de la contraseña
//     $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

//     $sql = "INSERT INTO usuarios (nombre, password, email, role_id) VALUES (:nombre, :password, :email, :role_id)";
//     $stmt = $pdo->prepare($sql);

//     // Vincula los parámetros
//     $stmt->bindParam(':nombre', $nombre);
//     $stmt->bindParam(':password', $hashedPassword);
//     $stmt->bindParam(':email', $email);
//     $stmt->bindParam(':role_id', $role_id, PDO::PARAM_INT);

    

//     // Ejecuta y verifica el resultado
//     if ($stmt->execute()) {
//         echo "Usuario creado con éxito"; // Retorna true si se crea el usuario
//         return true;
//     } else {
//         echo "Hubo un error al crear el usuario"; // Maneja el error si algo falla
//         return false;
//     }
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturar valores del formulario
    $dni = $_POST['dni']; 
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    // $confirmar_contrasena = $_POST['confirmar-contrasena'];

    // Asignar el rol predeterminado (por ejemplo, "Usuario" con role_id = 1)
    $role_id_predeterminado = 1; // Ajusta este valor según el ID del rol "Usuario" en tu tabla `roles`

    // Verificar que las contraseñas coincidan
    // if ($contrasena !== $confirmar_contrasena) {
    //     die('Las contraseñas no coinciden.');
    // }

    // Encriptar la contraseña
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Empezar una transacción para asegurarse de que tanto el usuario como el legajo se insertan correctamente
        $pdo->beginTransaction();

        // Paso 1: Insertar el nuevo usuario en la tabla usuarios
        $sql_usuario = "INSERT INTO usuarios (dni, nombre, email, password, role_id) 
                        VALUES (:dni, :nombre, :email, :password, :role_id)";
        $stmt_usuario = $pdo->prepare($sql_usuario);
        $stmt_usuario->execute([
            ':dni' => $dni,
            ':nombre' => $nombre,
            ':email' => $email,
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
    $pdo = null;


}
function editarUsuario($pdo, $id, $dni, $nombre, $password, $email, $role_id) {
    // Si se proporciona una nueva contraseña, se actualiza.
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET nombre = :nombre, dni = :dni, password = :password, email = :email, role_id = :role_id WHERE id_usuario = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            
            ':id' => $id,
            ':dni' => $dni,
            ':nombre' => $nombre,
            ':password' => $hashed_password,
            ':email' => $email,
            ':role_id' => $role_id
        ]);
    } else {
        // Si no se proporciona una nueva contraseña, no se actualiza.
        $sql = "UPDATE usuarios SET dni = :dni, nombre = :nombre, email = :email, role_id = :role_id WHERE id_usuario = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':dni' => $dni,
            ':nombre' => $nombre,
            ':email' => $email,
            ':role_id' => $role_id
        ]);
    }
    echo "Usuario editado con éxito.";

    $pdo = null;

}

// Borrar un usuario
function borrarUsuario($pdo, $id) {
    $sql = "DELETE FROM usuarios WHERE id_usuario = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();

    $pdo = null;


}


// Manejo de solicitudes POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['crear'])) {
        crearUsuario($pdo, $_POST['dni'], $_POST['nombre'], $_POST['password'], $_POST['email'], $_POST['role_id']);
    } elseif (isset($_POST['editar'])) {
        editarUsuario($pdo, $_POST['id'],$_POST['dni'], $_POST['nombre'], $_POST['password'], $_POST['email'], $_POST['role_id']);
    } elseif (isset($_POST['borrar'])) {
        borrarUsuario($pdo, $_POST['id']);
    }
    
}


?>