<?php
//vista de la funcion para que la rectora administre roles:
require 'conexiones/db.php';

// Consulta con JOIN para obtener el nombre del rol
$sql = "
    SELECT u.id_usuario, u.nombre, u.email, u.role_id, r.role 
    FROM usuarios u
    JOIN roles r ON u.role_id = r.id_role";
$stmt = $pdo->query($sql);
$usuarios = $stmt->fetchAll();

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./asset/css/lista_postulantes.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,700;1,500&display=swap" rel="stylesheet">
    <title>Rectoría</title>
</head>
<body>
<div class="content-container">
<h2 class="roboto-bold">Editar / asignar Roles</h2>
<div class="table-container">
<table class="roboto-regular">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Rol</th>
        <th>Acciones</th>
    </tr>
    <?php foreach ($usuarios as $usuario): ?>
    <tr>
        <td class="td-1"><?php echo $usuario['id_usuario']; ?></td>
        <td class="td-1"><?php echo $usuario['nombre']; ?></td>
        <td class="td-1"><?php echo $usuario['email']; ?></td>
        <td class="td-1"><?php echo $usuario['role']; ?></td>
        <td>
            <form method="POST" action="conexiones/editar_rol.php">
                <select name="role_id">
                    <option value="1" <?php if($usuario['role_id'] == 1) echo 'selected'; ?>>profesor</option>
                    <option value="2" <?php if($usuario['role_id'] == 2) echo 'selected'; ?>>evaluador</option>
                    <!-- <option value="3" <?php //if($usuario['role_id'] == 3) echo 'selected'; ?>>rectora</option> -->
                </select>
                <input type="hidden" name="id" value="<?php echo $usuario['id_usuario']; ?>">
                <button type="submit">Cambiar rol</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
</div>
    
</body>
</html>