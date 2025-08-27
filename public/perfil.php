<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="asset/css/lista_postulantes.css">
    <title>Página de Perfil</title>
    <style>
        * {
            box-sizing: border-box;
        }
        .wrapper {
            display:grid;
            grid-template-columns: repeat(3, 1fr);
            grid-gap: 6px;
            grid-auto-rows: minmax(100px, auto);
            max-width: 940px;
            margin: 10px auto;
        }
        .wrapper > div {
            border: 2px solid #4a5c6a;
            border-radius: 5px;
            background-color: white;
            padding: 1em;
        }
        .item1 {
            margin-top: 15px;
            grid-column: 2/3;
            grid-row: 1/2;
        }
        .item3 {
            margin-top: 15px;
            grid-column: 1/4;
            grid-row: 2/5;
            display:table;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px 12px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #11212d;
            color: #ccd0cf;
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>   
    
    <div class="wrapper">

        <div class="item1 roboto-bold">
            
            <h2>Datos Personales</h2>

            <?php 
                if (isset($_SESSION['nombre']) && isset($_SESSION['role'])) {
                echo "Bienvenido: " . htmlspecialchars($_SESSION['nombre']) . "<br>";
                echo "Rol: " . htmlspecialchars($_SESSION['role']) . "<br>";
                // Mostrar el nombre del rol
                } else {
                echo 'Usuario no disponible';
                } 
            ?>

        </div>

        <div class="item3">

            <?php require 'conexiones/db.php'; ?>

            <h2>Mis Documentos</h2>

        <?php
        // session_start(); // Inicia la sesión

        // Obtener el legajo_id del usuario logueado desde la sesión
        $legajo_id = $_SESSION['id_legajo'] ?? null; // Asegúrate de que 'legajo_id' está en la sesión

        // Función para obtener documentos filtrados por legajo_id
        function obtenerDocumentos($pdo, $legajo_id) {
            $sql = "SELECT d.id_doc, td.nombre AS tipo_documento, d.descripcion, d.legajo_id, d.entidad, d.nombre_archivo, d.extension_archivo
                    FROM documentos d
                    INNER JOIN tipos_documentos td ON d.tipo_doc_id = td.id_tipo_doc
                    WHERE d.legajo_id = :id_legajo";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id_legajo', $legajo_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // Validar si el legajo_id está disponible
        if ($legajo_id) {
            // Obtener los archivos subidos solo para el usuario actual
            $documentos = obtenerDocumentos($pdo, $legajo_id);
        } else {
            $documentos = []; // Si no hay legajo_id en la sesión, no mostrar documentos
        }
        ?>
        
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
                        <td><?php echo htmlspecialchars($documento['tipo_documento']); ?></td>
                        <td><?php echo htmlspecialchars($documento['descripcion']); ?></td>
                        <td><?php echo htmlspecialchars($documento['legajo_id']); ?></td>
                        <td><?php echo htmlspecialchars($documento['entidad']); ?></td>
                        <td><?php echo htmlspecialchars($documento['nombre_archivo']); ?></td>
                        <td><?php echo htmlspecialchars($documento['extension_archivo']); ?></td>
                        <td><a href="archivos/ver_archivo.php?id_doc=<?php echo $documento['id_doc']; ?>" target="_blank">Ver</a></td>
                        <td><a href="archivos/descargar_archivo.php?id_doc=<?php echo $documento['id_doc']; ?>">Descargar</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        </div> 
    </div>
</body>
</html>