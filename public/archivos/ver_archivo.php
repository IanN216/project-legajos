<?php
require '../conexiones/db.php';

if (isset($_GET["id_doc"])) {
    $id = $_GET["id_doc"];
    
    $sql = "SELECT * FROM documentos WHERE id_doc = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $archivo = $stmt->fetch(PDO::FETCH_ASSOC);
        
    if ($archivo) {
            // Determinar el tipo de archivo para mostrar en el navegador
            $extension = strtolower($archivo['extension_archivo']);
            $tipoMime = '';
            switch ($extension) {
                case 'pdf':
                    $tipoMime = 'application/pdf';
                    break;
                case 'jpg':
                case 'jpeg':
                    $tipoMime = 'image/jpeg';
                    break;
                case 'png':
                    $tipoMime = 'image/png';
                    break;
                case 'doc':
                    $tipoMime = 'application/msword';
                    break;
                case 'docx':
                    $tipoMime = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
                    break;
                default:
                    die("Tipo de archivo no soportado.");
            }
    
            // Enviar los encabezados adecuados para ver o descargar el archivo
            header("Content-Type: $tipoMime");
            header('Content-Disposition: inline; filename="' . $archivo['nombre_archivo'] . '"');
            echo base64_decode($archivo['archivo']);
        } else {
            echo "Archivo no encontrado.";
        }
    } else {
        echo "ID de archivo no proporcionado.";
    }
}
