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
        
        // Decodifica el contenido del archivo
        $content = base64_decode($archivo["archivo"]);
        
        // Enviar cabeceras para la descarga del archivo
        header("Content-Description: File Transfer");
        header("Content-Type: " . $archivo["extension_archivo"]);
        header("Content-Disposition: attachment; filename=" . $archivo["nombre_archivo"]);
        header("Content-Length: " . strlen($content));
        header("Pragma: public");
        header("Cache-Control: must-revalidate");
        header("Expires: 0");

        // Envía el contenido del archivo
        echo $content;
        exit();
    } else {
        echo "Archivo no encontrado.";
    }
} else {
    echo "ID del documento no proporcionado.";
}
?>
