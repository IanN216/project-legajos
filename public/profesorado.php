<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="asset/css/styles.css">
    <script src="asset/js/popup.js"></script>
    <script src="asset/js/uploader.js"></script>
    <title>Profesorado</title>
</head>

<body>
    <?php require 'header.php';

    require 'usuarios/crud_usuarios.php';
    
    $tipodocumento = obtenerTiposDocumentos($pdo);
    $array_aux = array_slice($tipodocumento, 1, 3);
    $array_aux2 = array_slice($tipodocumento, 4, 6);


    // $legajos = obtenerLegajos($pdo)
    ?>
    <!--enlaza con el encabezado-->
    
    <div class="tab-buttons"><!--son los botones que cambian de interfaz-->
        <div class="tab-button" id="btn-prof" onclick="showTab(0)">Profesorado</div>
        <div class="tab-button" id="btn-tec"><a href="tecnicatura.php">Tecnicatura</a></div>
    </div>

    <style>#warning {background-color:yellow; padding-left:1em;}</style>
<div id="warning" ><label>sólo se pueden aceptar y subir archivos tipo: .doc, .docx, .png, .pdf</label></div>

<div class="tab" id="tab-0">
    <div class="image-container image-grid">
        <div class="image-box" onclick="openModal(1)" id="prof.titulo"><label class="image-label">Título</label><img class="imagenes" src="asset/images/modal1.png" alt="Imagen 1"></div>
        <div class="image-box" onclick="openModal(2)" id="prof.posgrados"><label class="image-label">Posgrados</label><img class="imagenes" src="asset/images/modal2.png" alt="Imagen 2"></div>
        <div class="image-box" onclick="openModal(3)" id="prof.postitulos"><label class="image-label">Postítulos</label><img class="imagenes" src="asset/images/modal3.png" alt="Imagen 3"></div>
        <div class="image-box" onclick="openModal(4)" id="prof-antiguedad"><label class="image-label">Antigüedad Docente</label><img class="imagenes" src="asset/images/modal4.png" alt="Imagen 4" ></div>
        <div class="image-box" onclick="openModal(5)" id="prof-antecedentes"><label class="image-label">Antecedentes de Desarrollo Profesionales</label><img class="imagenes" src="asset/images/modal5.png" alt="Imagen 5"></div>
        <div class="image-box" onclick="openModal(6)" id="prof-cargos"><label class="image-label">Cargos obtenidos por concurso</label><img class="imagenes" src="asset/images/modal6.png" alt="Imagen 6"></div>
    </div>
</div>

<!-- <action="upload.php" method="post" enctype="multipart/form-data">
    <input id="fileInput" accept=".png,.pdf,.doc,.docx" required>
    <button type="submit">Subir archivo</button>
</form> -->
<div id="modal1" class="modal"> <!--Títulos-->
    <div class="modal-content">
        <span class="close" onclick="closeModal(1)">&times;</span>
        <form id="uploadForm" action="upload.php" method="POST" enctype="multipart/form-data">    
            <label for="fileUploadTitulo">Seleccione un archivo:</label>
            <input type="file" id="fileUploadTitulo" name="fileUpload" accept=".png, .doc, .docx" required>  
            
            <br><br>
            <label for="descripcion">Descripción</label>
                <input type="text" id="descripcion" name="descripcion" required>

            <br><br>

                <label for="entidad">Entidad</label>
                <input type="text" id="entidad" name="entidad" required>
            
            <br><br>
            
        </form>
        <p id="output"></p>
    </div>
</div>

<div id="modal2" class="modal"> <!--Posgrados-->
    <div class="modal-content">
        <span class="close" onclick="closeModal(2)">&times;</span>

        <!-- Select para elegir tipo de posgrado -->

        <label for="posgradoSelect">Seleccione el tipo de posgrado:</label>
        <input type="file" id="archivo" name="arch" required>
        <select>
            <option value="" disabled selected>Seleccione una opción</option>
            <?php foreach ($array_aux as $tipo): ?>
            <option value="<?= $tipo['id_tipo_doc']; ?>"> <?= $tipo['nombre']; ?></option>
            
            <!-- <option value="3">Maestría</option>
            <option value="4">Doctorado</option> -->
            <?php endforeach; ?>
        </select>

            <br><br>
            <label for="descripcion">Descripción</label>
                <input type="text" id="descripcion" name="descripcion" required>

            <br><br>

                <label for="entidad">Entidad</label>
                <input type="text" id="entidad" name="entidad" required>
            
            <br><br>
            <!-- Botón para subir archivos -->
            <button type="submit">Subir archivo</button>
        </form>

        
    </div>
</div>


<div id="modal3" class="modal"> <!--Postítulos-->
    <div class="modal-content">


        <span class="close" onclick="closeModal(3)">&times;</span>

        <!-- Select para elegir tipo de postítulo -->
        <label for="postituloSelect">Seleccione el tipo de postítulo:</label>
        <select>
           
            <option value="" disabled selected>Seleccione una opción</option>
            <?php foreach ($array_aux2 as $tipo): ?>
            <option value="<?= $tipo['id_tipo_doc']; ?>"> <?= $tipo['nombre']; ?></option>
            <!-- <option value="3">Maestría</option>
            <option value="4">Doctorado</option> -->
            <?php endforeach; ?>
        </select>

        <form id="uploadFormPostitulos" action="upload.php" method="post" enctype="multipart/form-data">

            <!-- Sección 1: Actualización Académica -->
            <div id="sectionActualizacionAcademica" class="upload-section" style="display: none;">
                <p>1. Actualización Académica</p>    
                <label for="fileUploadActualizacionAcademica">Seleccione un archivo:</label>
                <input type="file" id="fileUploadActualizacionAcademica" name="fileUploadActualizacionAcademica" accept=".png,.pdf,.doc,.docx" required><br><br>
                <p id="outputActualizacionAcademica"></p>
            </div>

            <!-- Sección 2: Especialización Superior -->
            <div id="sectionEspecializacionSuperior" class="upload-section" style="display: none;">
                <p>2. Especialización Superior</p>    
                <label for="fileUploadEspecializacionSuperior">Seleccione un archivo:</label>
                <input type="file" id="fileUploadEspecializacionSuperior" name="fileUploadEspecializacionSuperior" accept=".png,.pdf,.doc,.docx" required><br><br>
                <p id="outputEspecializacionSuperior"></p>
            </div>

            <!-- Sección 3: Doctorado -->
            <div id="sectionDoctoradoPostitulo" class="upload-section" style="display: none;">
                <p>3. Doctorado</p>                
                <label for="fileUploadDoctoradoPostitulo">Seleccione un archivo:</label>
                <input type="file" id="fileUploadDoctoradoPostitulo" name="fileUploadDoctoradoPostitulo" accept=".png,.pdf,.doc,.docx" required><br><br>
                <p id="outputDoctoradoPostitulo"></p>

                
            </div>

            <br><br>
            <label for="descripcion">Descripción</label>
                <input type="text" id="descripcion" name="descripcion" required>

            <br><br>

                <label for="entidad">Entidad</label>
                <input type="text" id="entidad" name="entidad" required>
            
            <br><br>
            
            <!-- Botón para subir archivos -->
            <button type="submit">Subir archivo</button>   
        </form>
        

    </div>
</div>






<div id="modal4" class="modal"> <!--Antiguedad Docente-->
    <div class="modal-content">
        <span class="close" onclick="closeModal(4)">&times;</span>

        <form id="uploadForm" action="upload.php" method="post" enctype="multipart/form-data">
            <div> <p>1.Cargos u horas catedras en el Nivel</p>    
                <label for="fileUpload">Seleccione un archivo:</label>
                <input type="file" id="fileUpload fileInput" name="fileUpload" accept=".png,.pdf,.doc,.docx" required><br><br>    
            <p id="output"></p>    
            </div>

            <div> <p>2.Cargo Directivos o de Conduccion</p>
                <label for="fileUpload">Seleccione un archivo:</label>
                <input type="file" id="fileUpload fileInput" name="fileUpload" accept=".png,.pdf,.doc,.docx" required><br><br>
            <p id="output"></p>
            </div>
        </form>     

        <script src="script.js"></script></p>
    </div>
</div>

<div id="modal5" class="modal"> <!--Antecedentes de Desarrollo Profesionales-->
    <div class="modal-content">
        <span class="close" onclick="closeModal(5)">&times;</span>

        <form id="uploadForm" action="upload.php" method="post" enctype="multipart/form-data">
            <div> <p>1.Catedra o Cargos</p>    
                <label for="fileUpload">Seleccione un archivo:</label>
                <input type="file" id="fileUpload fileInput" name="fileUpload" accept=".png,.pdf,.doc,.docx" required><br><br>    
            <p id="output"></p>    
            </div>
        
            <div> <p>Cargos de la Res 1455/14</p>
                <input type="radio" id="image" name="fileType" value="image">
                <label for="image">Imagen</label><br>
                <input type="radio" id="document" name="fileType" value="document">
                <label for="document">Documento</label><br>
                <label for="fileUpload">Seleccione un archivo:</label>
                <input type="file" id="fileUpload" name="fileUpload fileInput" accept=".png,.pdf,.doc,.docx" required><br><br>
                <p id="output"></p>
            </div>
        </form>

        <script src="script.js"></script></p>
    </div>
</div>

<div id="modal6" class="modal"> <!--Cargos obtenidos por concurso-->
    <div class="modal-content">
        <span class="close" onclick="closeModal(6)">&times;</span>
        <h2>cursos</h2>

            <form id="uploadForm" action="upload.php" method="post" enctype="multiprt/form-data">
                <div> <p>40 a 60 hs</p>
                    <label for="fileUpload">Seleccione un archivo:</label>
                    <input type="file" id="fileUpload fileInput" name="fileUpload" accept=".png,.pdf,.doc,.docx" required><br><br>
                <p id="output"></p>
                </div>

                <div> <p>61 a 100 hs</p>
                    <label for="fileUpload">Seleccione un archivo:</label>
                    <input type="file" id="fileUpload fileInput" name="fileUpload" accept=".png,.pdf,.doc,.docx" required><br><br>
                <p id="output"></p>
                </div>

                <div> <p>3.101 a 150 hs</p>
                    <label for="fileUpload">Seleccione un archivo:</label>
                    <input type="file" id="fileUpload fileInput" name="fileUpload" accept=".png,.pdf,.doc,.docx" required><br><br>
                    <p id="output"></p> 
                </div>

                <div> <p>jornada, ateneos, foros, talleres, sim</p>
                    <input type="radio" id="image" name="fileType" value="image">
                    <label for="image">Imagen</label><br>
                    <input type="radio" id="document" name="fileType" value="document">
                    <label for="document">Documento</label><br>
                    <label for="fileUpload">Seleccione un archivo:</label>
                    <input type="file" id="fileUpload fileInput" name="fileUpload" accept=".png,.pdf,.doc,.docx" required><br><br>
                <p id="output"></p>
                </div>
            </form>
            
        <script src="script.js"></script></p>
    </div>
</div>

<button type="submit" id="submit">Subir archivos</button>

</body>
</html>
