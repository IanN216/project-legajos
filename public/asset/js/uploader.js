document.getElementById('uploadForm').addEventListener('submit', function(event) {
    const fileInput = document.getElementById('fileInput');
    const file = fileInput.files[0];
    const allowedExtensions = /(\.png|\.pdf|\.doc|\.docx)$/i;
  
    if (!allowedExtensions.exec(file.name)) {
      alert('Tipo de archivo no soportado. Solo se permiten archivos .png, .pdf, .doc, .docx');
      event.preventDefault();
      return;
    }
  
    if (file.size > 5000000) {  // Limite de 5MB
      alert('El archivo es demasiado grande. El tamaño máximo permitido es 5MB.');
      event.preventDefault();
      return;
    }
  });
  