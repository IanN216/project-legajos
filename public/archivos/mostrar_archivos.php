<?php
require '../conexiones/db.php';
require 'header.php';

function obtenerDocumentos($pdo) {
    $sql = "SELECT d.id_doc, td.nombre AS tipo_documento, d.descripcion, d.legajo_id, d.entidad, d.nombre_archivo, d.extension_archivo
            FROM documentos d
            INNER JOIN tipos_documentos td ON d.tipo_doc_id = td.id_tipo_doc";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Obtener los archivos subidos
$documentos = obtenerDocumentos($pdo);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Documentos</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px 12px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>

<h2>Lista de Documentos</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Descripcion</th>
            <th>legajo</th>
            <th>entidad</th>
            <th>nombre del archivo</th>
            <th>extension del archivo</th>
            <th>ver</th>
            <th>Descargar</th>

        </tr>
    </thead>
    <tbody>
        <?php foreach ($documentos as $documento): ?>
            <tr>
                <td><?php echo htmlspecialchars($documento['id_doc']); ?></td>
                <td><?php echo htmlspecialchars($documento['tipo_documento']); ?></td> <!-- Mostrar el nombre del tipo -->
                <td><?php echo htmlspecialchars($documento['descripcion']); ?></td>
                <td><?php echo htmlspecialchars($documento['legajo_id']); ?></td>
                <td><?php echo htmlspecialchars($documento['entidad']); ?></td>
                <td><?php echo htmlspecialchars($documento['nombre_archivo']); ?></td>
                <td><?php echo htmlspecialchars($documento['extension_archivo']); ?></td>




                <td>
                    <!-- Enlace para ver el archivo (por ejemplo, una imagen o PDF) -->
                    <a href="ver_archivo.php?id_doc=<?php echo $documento['id_doc']; ?>" target="_blank">Ver</a>
                </td>
                <td>
                    <!-- Enlace para descargar el archivo -->
                    <a href="descargar_archivo.php?id_doc=<?php echo $documento['id_doc']; ?>">Descargar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
