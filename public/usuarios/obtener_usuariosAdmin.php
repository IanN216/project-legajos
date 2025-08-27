
<?php
include 'crud_usuarios.php';


$usuarios = obtenerUsuariosAdmin($pdo);


function obtenerRolesporId($pdo) {
    $sql = "SELECT u.role_id, r.role 
            FROM usuarios u
            INNER JOIN roles r ON u.role_id = r.id_role";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Obtenemos todos los roles
$roles = obtenerRolesporId($pdo);

// Creamos un array asociativo para mapear role_id a nombre
$rolesMap = [];
foreach ($roles as $role) {
    $rolesMap[$role['role_id']] = $role['role'];
}

?>

<table border="1">
    <tr>
        <th>ID</th>
        <th>DNI</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Rol</th>
        <th>Acciones</th>
    </tr>
    <?php foreach ($usuarios as $usuario): ?>
        <tr>
            <td><?php echo htmlspecialchars($usuario['id_usuario']); ?></td>
            <td><?php echo htmlspecialchars($usuario['dni']); ?></td>
            <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
            <td><?php echo htmlspecialchars($usuario['email']); ?></td>
            <td><?php echo htmlspecialchars(isset($rolesMap[$usuario['role_id']]) ? $rolesMap[$usuario['role_id']] : 'Desconocido'); ?></td>

            <td>
                <form class="editarBorrarForm" method="POST">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id_usuario']); ?>">
                    <input type="number" name="dni" value="<?php echo htmlspecialchars($usuario['dni']); ?>" required>
                    <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                    <input type="password" name="password" placeholder="Contraseña">
                    <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                    <input type="number" name="role_id" value="<?php echo htmlspecialchars($usuario['role_id']); ?>" required>
                    <button type="submit" name="editar">Editar</button>
                    <button type="submit" name="borrar">Borrar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
