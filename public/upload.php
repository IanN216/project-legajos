<?php
ob_start(); // Iniciar el almacenamiento en búfer de salida

require 'conexiones/db.php'; // Asegúrate de tener la conexión a la base de datos
require 'header.php';

// session_start();

if (!isset($_SESSION['id_legajo'])) {
    echo "Error: No se encontró el legajo del usuario en sesión.";
    exit;
}

if (isset($_POST['submit'])) {
    // Recibir datos del formulario
    $tipo_doc_id = $_POST['tipo_doc'];
    $descripcion = $_POST['descripcion'];
    $entidad = $_POST['entidad'];
    $legajo_id = $_SESSION['id_legajo']; // Obtener id_legajo de la sesión

    // Validar si se subió el archivo
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {
        // Obtener información del archivo
        $nombreArchivo = $_FILES['archivo']['name'];
        $tipoArchivo = $_FILES['archivo']['type'];
        $extensionArchivo = pathinfo($nombreArchivo, PATHINFO_EXTENSION);

        // Leer el contenido del archivo y convertirlo a base64
        $archivoTemp = $_FILES['archivo']['tmp_name'];
        $archivoContenido = file_get_contents($archivoTemp);
        $archivoBase64 = base64_encode($archivoContenido);

        // Insertar los datos en la base de datos
        $sql = "INSERT INTO documentos (tipo_doc_id, descripcion, legajo_id, entidad, archivo, nombre_archivo, extension_archivo)
                VALUES (:tipo_doc_id, :descripcion, :legajo_id, :entidad, :archivo, :nombre_archivo, :extension_archivo)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':tipo_doc_id', $tipo_doc_id);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':legajo_id', $legajo_id);
        $stmt->bindParam(':entidad', $entidad);
        $stmt->bindParam(':archivo', $archivoBase64);
        $stmt->bindParam(':nombre_archivo', $nombreArchivo);
        $stmt->bindParam(':extension_archivo', $extensionArchivo);

        if ($stmt->execute()) {
            header('Location: /proyecto_legajos_Frontend-DB/versionDeDavid/public/archivos/mostrar_archivos.php');
            exit; // Detener cualquier procesamiento adicional
        } else {
            echo "Error al guardar el archivo.";
        }
    } else {
        echo "Error al subir el archivo.";
    }
}

ob_end_flush(); // Enviar el contenido del búfer de salida y deshabilitar el almacenamiento en búfer
?>
