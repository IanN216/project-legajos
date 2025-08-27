<?php
// //logica para que el grud funcione y administre los roles
// require 'db.php';

// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $id = $_POST['id'];
//     $nuevo_rol = $_POST['role_id'];

//     $sql = "UPDATE usuarios SET role_id = :role_id WHERE id = :id";
//     $stmt = $pdo->prepare($sql);

//     // Ejecutar la consulta y verificar si fue exitosa
//     if ($stmt->execute(['role_id' => $nuevo_rol, 'id' => $id])) {
//         echo 'Rol actualizado con éxito';
        
//         // Redirige a la página anterior
//         header("Location: " . $_SERVER['HTTP_REFERER']);
//         exit(); // Asegura que no se ejecute más código después de la redirección
//     } else {
//         echo 'Error al actualizar el rol.';
//     }
// }

require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nuevo_rol = filter_input(INPUT_POST, 'role_id', FILTER_VALIDATE_INT);

    // Validar si el ID y el nuevo rol son enteros válidos
    if ($id === false || $nuevo_rol === false) {
        echo 'Datos inválidos.';
        exit();
    }

    // Intentar la actualización del rol
    try {
        $sql = "UPDATE usuarios SET role_id = :role_id WHERE id_usuario = :id";
        $stmt = $pdo->prepare($sql);

        // Ejecutar la consulta
        if ($stmt->execute(['role_id' => $nuevo_rol, 'id' => $id])) {
            echo 'Rol actualizado con éxito';
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else {
            echo 'Error al actualizar el rol.';
        }
    } catch (PDOException $e) {
        echo 'Error en la base de datos: ' . $e->getMessage();
    }
}
?>



