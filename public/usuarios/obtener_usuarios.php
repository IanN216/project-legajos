<?php
include 'crud_usuarios.php';
require 'header.php';

$buscador = isset($_GET['buscador']) ? $_GET['buscador'] : null;
$usuarios = obtenerUsuarios($pdo, $buscador);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Postulantes</title>
    <link rel="stylesheet" href="../asset/css/lista_postulantes.css">
</head>
<body>
    <div class="content-container">
        <h2>Lista de Postulantes</h2>

        <!-- Formulario de búsqueda -->
        <form action="obtener_usuarios.php" method="get">
            <label for="buscador" style="margin-right: 10px;">Buscar:</label>
            <input class="buscador" name="buscador" type="text" id="buscador" value="<?php echo htmlspecialchars($buscador); ?>" placeholder="Nombre o DNI">
            <button class="button4" type="submit">Enviar</button>
        </form>

        <!-- Tabla de usuarios -->
        <div class="table-container">
            <table>
                <tr>
                    <!-- <th>ID</th> -->
                    <th>DNI</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol ID</th>

                    <th>Ver Legajo</th>
                </tr>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <!-- <td> echo htmlspecialchars($usuario['id_usuario']); </td> -->
                        <td><?php echo htmlspecialchars($usuario['dni']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['role_id']); ?></td>


                        <td>
                        <a href="ver_archivos_un_usuario.php?id_usuario=<?php echo $usuario['id_usuario']; ?>">Ver</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>
</html>
