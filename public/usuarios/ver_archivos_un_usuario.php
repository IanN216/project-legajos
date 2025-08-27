<?php
// Conexión a la base de datos y obtención del id_usuario desde la URL
require 'header.php';
require '../conexiones/db.php';
include 'crud_usuarios.php';
require '../archivos/ver_archivo.php';


// Obtener el usuario_id desde la URL
$usuario_id = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : null; // Asegúrate de que la clave sea 'id_usuario'

// Obtener el id_legajo correspondiente al usuario_id
$id_legajo = $usuario_id ? obtenerLegajoId($pdo, $usuario_id) : null;

// Obtener los documentos del id_legajo
$documentos = $id_legajo ? obtenerDocumentos($pdo, $id_legajo) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Documentos</title>
    <link rel="stylesheet" href="../asset/css/styles.css">

    <style>
        /* Fondo con degradado */
        html, body {
            background: linear-gradient(0deg, rgba(90,193,139,1) 0%, rgba(220,224,221,1) 61%, rgba(255,255,255,1) 91%);
            font-family: Arial, sans-serif;
        }
        
        /* Contenedor principal */
        .content-container {
            max-width: 940px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Estilos del encabezado */
        h2 {
            font-size: 1.8em;
            text-align: center;
            margin-bottom: 20px;
            color: #4CAF50;
        }

        /* Tabla de documentos */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #f4f4f4;
            color: #333;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
    <div class="content-container">
        <h2>Lista de Documentos del Usuario</h2>

        <!-- Tabla de documentos -->
        <div class="table-container">
            <table>
                <tr>
                    <th>Tipo de Documento</th>
                    <th>Descripción</th>
                    <th>Entidad</th>
                    <th>Nombre de Archivo</th>
                    <th>Descargar</th>
                    <th>Ver Documento</th>
                </tr>
                <?php if ($documentos): ?>
                    <?php foreach ($documentos as $documento): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($documento['tipo_documento']); ?></td>
                            <td><?php echo htmlspecialchars($documento['descripcion']); ?></td>
                            <td><?php echo htmlspecialchars($documento['entidad']); ?></td>
                            <td><?php echo htmlspecialchars($documento['nombre_archivo']); ?></td>
                            <td>
                                <a href="../archivos/descargar_archivo.php?id_doc=<?php echo $documento['id_doc']; ?>">Descargar</a>
                            </td>
                            <td><a href="../archivos/ver_archivo.php?id_doc= <?php echo $documento['id_doc']; ?>" target="_blank">Ver</a></td>

                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No se encontraron documentos para este usuario.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</body>
</html>