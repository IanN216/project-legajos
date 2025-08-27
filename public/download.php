<?php
require 'conexiones/db.php';
if (isset($_GET["id_doc"])){
    $id=$_GET["id_doc"];
    $sql = "SELECT * FROM documentos WHERE id_doc = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        if ($stmt->rowCount()>0){//devuelve un resultado que recivio
            $archivo=$stmt->fetch(PDO::FETCH_ASSOC);
            
            $content = base64_decode($archivo["archivo"]);
            header("content-description: file Transefer");
            header("content-type: ". $archivo["extension_archivo"]);
            header("content-disposition: attachment; filename=". $archivo["nombre_archivo"]);
            header("content-length: ". strlen($content));
            echo $content;
            

        
        }
}
?>