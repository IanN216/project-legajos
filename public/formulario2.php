<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="asset/css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,700;1,500&display=swap" rel="stylesheet">
    <title>Profesorado</title>
</head>

<body>

    <?php 
        require 'header.php';
        require 'usuarios/crud_usuarios.php';

        $tipodocumento = obtenerTiposDocumentos($pdo);
        $array_aux = array_slice($tipodocumento, 1, 3);
        $array_aux2 = array_slice($tipodocumento, 4, 6);
        // $legajos = obtenerLegajos($pdo)


        function obtenerListado($pdo){
            $sql = "SELECT doc_configs.*, tipos_documentos.nombre, padre.nombre as padre
            FROM `doc_configs` left join tipos_documentos on doc_configs.tipo_doc_id = 
            tipos_documentos.id_tipo_doc LEFT join tipos_documentos padre on 
            doc_configs.tipo_doc_padre_id = padre.id_tipo_doc";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        $listado = obtenerListado($pdo);
    ?>

    <h1 id="titulo-subir-archivos" class="roboto-bold">Subir Archivos de Legajo</h1>

    <div class="tab-buttons roboto-bold"><!--son los botones que cambian de interfaz-->
        <button type="button" class="tab-button selected" id="btn-prof" >Profesorado</button>
        <button type="button" class="tab-button" id="btn-tec">Tecnicatura</button>
    </div>

    <div class="tab roboto-regular" id="content-table">
        <div class="image-container image-grid">
            <div class="image-box" onclick="openModal(1)" id="image-1"><label class="image-label">Título</label><img class="imagenes" src="asset/images/modal1.png" alt="Imagen 1"></div>
            <div class="image-box" onclick="openModal(2)" id="image-2"><label class="image-label">Posgrados</label><img class="imagenes" src="asset/images/modal2.png" alt="Imagen 2"></div>
            <div class="image-box" onclick="openModal(3)" id="image-3"><label class="image-label">Postítulos</label><img class="imagenes" src="asset/images/modal3.png" alt="Imagen 3"></div>
            <div class="image-box" onclick="openModal(4)" id="image-4"><label class="image-label">Antigüedad Docente</label><img class="imagenes" src="asset/images/modal4.png" alt="Imagen 4" ></div>
            <div class="image-box" onclick="openModal(5)" id="image-5"><label class="image-label">Antecedentes de Desarrollo Profesionales</label><img class="imagenes" src="asset/images/modal5.png" alt="Imagen 5"></div>
            <div class="image-box" onclick="openModal(6)" id="image-6"><label class="image-label">Cargos obtenidos por concurso</label><img class="imagenes" src="asset/images/modal6.png" alt="Imagen 6"></div>
            <div class="image-box" onclick="openModal(7)" id="image-7"><label class="image-label">Antecedentes de Desempeño Profesional</label><img class="imagenes" src="asset/images/modal7.png" alt="Imagen 7"></div> <!--afines del espacio curricular -->
            <div class="image-box" onclick="openModal(8)" id="image-8"><label class="image-label">Otros Antecedentes orientados al perfil Profesional</label><img src="asset/images/modal8.png" alt="imagen 8" class="imagenes"></div>
        </div>
    </div>

    <!-- <action="upload.php" method="post" enctype="multipart/form-data">
    <input id="fileInput" accept=".png,.pdf,.doc,.docx" required>
    <button type="submit">Subir archivo</button>
    </form> -->

    <!-- Modal para Títulos -->
    <form class="roboto-regular" id="uploadFormTitulos" action="upload.php" method="post" enctype="multipart/form-data">
        <div id="modal1" class="modal"> 
            <div class="modal-content">
                <span class="close" onclick="closeModal(1)">&times;</span>

                <!-- Input oculto para id_tipo_doc, con valor predeterminado 1 para Título -->
                <input type="hidden" id="tipo_doc_id" name="tipo_doc" value="1">


                <!-- Input para subir el archivo -->
                <label for="archivo">Seleccione el archivo:</label>
                <input type="file" id="archivo" name="archivo" required>

                <br><br>

                <!-- Descripción del documento -->
                <label for="descripcion">Descripción:</label>
                <input type="text" id="descripcion" name="descripcion" required>

                <br><br>

                <!-- Entidad -->
                <label for="entidad">Entidad:</label>
                <input type="text" id="entidad" name="entidad" required>

                <br><br>

                <!-- Botón para subir el archivo -->
                <button type="submit" name="submit">Subir archivo</button>
            </div>
        </div>
    </form>

    <!--Posgrados-->
    <form class="roboto-regular" id="uploadFormPosgrados" action="upload.php" method="post" enctype="multipart/form-data">
        <div id="modal2" class="modal"> 
            <div class="modal-content">
                <span class="close" onclick="closeModal(2)">&times;</span>

            <!-- id_legajo ya no es necesario en el formulario -->
                <!-- Input para subir el archivo -->
                <label for="archivo">Seleccione el archivo:</label>
                <input type="file" id="archivo" name="archivo" required>

                <!-- Select para elegir el tipo de postítulo -->
                <label for="posgradoSelect">Seleccione el tipo de postítulo:</label>
                <select name="tipo_doc" id="posgradoSelect" required>
                    <option value="" disabled selected>Seleccione una opción</option>
                    <?php foreach ($array_aux as $tipo): ?>
                        <option value="<?= $tipo['id_tipo_doc']; ?>"> <?= $tipo['nombre']; ?></option>
                    <?php endforeach; ?>
                </select>

                <!-- Descripción del documento -->
                <label for="descripcion">Descripción:</label>
                <input type="text" id="descripcion" name="descripcion" required>
                        <br>
                        <br>
                <!-- Entidad -->
                <label for="entidad">Entidad:</label>
                <input type="text" id="entidad" name="entidad" required>
                        <br>
                        <br>

                <!-- Botón para subir el archivo -->
                <button type="submit" name="submit">Subir archivo</button>

            </div>
        </div>
    </form>

    <!--Postítulos-->
    <form class="roboto-regular" id="uploadFormPostitulos" action="upload.php" method="post" enctype="multipart/form-data">
        <div id="modal3" class="modal"> 
            <div class="modal-content">
                <span class="close" onclick="closeModal(3)">&times;</span>

                <!-- id_legajo ya no es necesario en el formulario -->
                <!-- Input para subir el archivo -->
                <label for="archivo">Seleccione el archivo:</label>
                <input type="file" id="archivo" name="archivo" required>

                <!-- Select para elegir el tipo de postítulo -->
                <label for="postituloSelect">Seleccione el tipo de postítulo:</label>
                <select name="tipo_doc" id="postituloSelect" required>
                    <option value="" disabled selected>Seleccione una opción</option>
                    <?php foreach ($array_aux2 as $tipo): ?>
                        <option value="<?= $tipo['id_tipo_doc']; ?>"> <?= $tipo['nombre']; ?></option>
                    <?php endforeach; ?>
                </select>

                <!-- Descripción del documento -->
                <label for="descripcion">Descripción:</label>
                <input type="text" id="descripcion" name="descripcion" required>
                        <br>
                        <br>
                <!-- Entidad -->
                <label for="entidad">Entidad:</label>
                <input type="text" id="entidad" name="entidad" required>
                        <br>
                        <br>

                <!-- Botón para subir el archivo -->
                <button type="submit" name="submit">Subir archivo</button>

            </div>
        </div>
    </form>

    <!--Antiguedad Docente -->
    <form class="roboto-regular" id="uploadFormAntiguedadDoc" action="upload.php" method="post" enctype="multipart/form-data">
        <div id="modal5" class="modal"> 
            <div class="modal-content">
                <span class="close" onclick="CloseModal(5)">&times;</span> 
                <!-- Input oculto para id_tipo_doc, con valor predeterminado 1 para Título -->
                <input type="hidden" id="tipo_doc_id" name="tipo_doc" value="1">


                <!-- Input para subir el archivo -->
                <label for="archivo">Seleccione el archivo:</label>
                <input type="file" id="archivo" name="archivo" required>

                <br><br>

                <!-- Descripción del documento -->
                <label for="descripcion">Descripción:</label>
                <input type="text" id="descripcion" name="descripcion" required>

                <br><br>

                <!-- Entidad -->
                <label for="entidad">Entidad:</label>
                <input type="text" id="entidad" name="entidad" required>

                <br><br>

                <!-- Botón para subir el archivo -->
                <button type="submit" name="submit">Subir archivo</button>
            </div>
        </div>
    </form>

    <!--Antecedentes de desarrollos profesionales -->
    <form class="roboto-regular" id="uploadFormAntecedentesProf" action="upload.php" method="post" enctype="multipart/form-data">
        <div id="modal4" class="modal"> 
            <div class="modal-content">
                <span class="close" onclick="CloseModal(4)">&times;</span> 
                <!-- Input oculto para id_tipo_doc, con valor predeterminado 1 para Título -->
                <input type="hidden" id="tipo_doc_id" name="tipo_doc" value="1">


                <!-- Input para subir el archivo -->
                <label for="archivo">Seleccione el archivo:</label>
                <input type="file" id="archivo" name="archivo" required>

                <br><br>

                <!-- Descripción del documento -->
                <label for="descripcion">Descripción:</label>
                <input type="text" id="descripcion" name="descripcion" required>

                <br><br>

                <!-- Entidad -->
                <label for="entidad">Entidad:</label>
                <input type="text" id="entidad" name="entidad" required>

                <br><br>

                <!-- Botón para subir el archivo -->
                <button type="submit" name="submit">Subir archivo</button>
            </div>
        </div>
    </form>

    <!--Cargos obtenidos por concurso -->
    <form class="roboto-regular" id="uploadFormCargosConcurso" action="upload.php" method="post" enctype="multipart/form-data">
        <div id="modal6" class="modal"> 
            <div class="modal-content">
                <span class="close" onclick="CloseModal(6)">&times;</span> 
                <!-- Input oculto para id_tipo_doc, con valor predeterminado 1 para Título -->
                <input type="hidden" id="tipo_doc_id" name="tipo_doc" value="1">


                <!-- Input para subir el archivo -->
                <label for="archivo">Seleccione el archivo:</label>
                <input type="file" id="archivo" name="archivo" required>

                <br><br>

                <!-- Descripción del documento -->
                <label for="descripcion">Descripción:</label>
                <input type="text" id="descripcion" name="descripcion" required>

                <br><br>

                <!-- Entidad -->
                <label for="entidad">Entidad:</label>
                <input type="text" id="entidad" name="entidad" required>

                <br><br>

                <!-- Botón para subir el archivo -->
                <button type="submit" name="submit">Subir archivo</button>
            </div>
        </div>
    </form>

    <!-- Antecedentes de desempeño profesional afines de Espacio Curricular -->
    <form class="roboto-regular" id="uploadformAntecedentesDesempeño" action="upload.php" method="post"enctype="multipart/form-data">
        <div id="modal7" class="modal">
        <span class="close" onclick="CloseModal(7)">&times;</span> 
        </div>
    </form>

    <!-- Otros antecedente orientados al perfil -->
    <form class="roboto-regular" id="uploadFormOtrosAntecedentes" action="upload.php" method="post" anctype="multipart/form-data">
        <div id="modal8" class="modal">
        <span class="close" onclick="CloseModal(8)">&times;</span>
        </div>
    </form>

<script src="asset/js/popup.js"></script>
<script src="asset/js/uploader.js"></script>
<script src="asset/js/alter-table.js"></script>
<script>
    const tiposDocumentos = <?php echo json_encode($Listado); ?>;


    const showModal = (tipoDocumentoId) => {
        document.getElementById('tipo_documento_id'). value = tipoDocumentoId;
        setOptionsOnChange('subTipoDocId', tipoDocumentoId, 1)
        document.getElementById('modal').style.display = 'block';
    }
    const closeModal = (modalId) => {
        document.getElementById('modal').style.display = 'none';
    }
    const setOptionsOnChange = (selectId, fatherId, tipoLegajo) => {
        makeOptions(filterByFatherId(fatherId, tipoLegajo), selectId);


    }
    const filterByFatherId = (fatherId, tipoLegajo) => {
        return tiposDocumentos.filter(
            tipo => tipo.tipo_documento_padre_id === father && 
            tipo.tipo_legajo_id === tipoLegajo
        );
    }

    const makeOptions = (tipos, selectId) => {
        const select = document.getElementById(selectId);

        if(!select) {
            console.error('No se encontró el select con id', selected);
            return;
        }

        if(!tipos) {
            console.error('No se encontraron tipos de documentos');
            return;

        }

        select.innerHTML = '';
        select.appendChild(document.createElement('option').text = 'Seleccione una opción');

        tipos.forEach(
            tipo=> {
                const option = document.createElement('option');
                option.value = tipo.id_tipo_doc;
                option.text = tipo.nombre;
                select.appendChild(option);
            }
        )
    }


</script>
