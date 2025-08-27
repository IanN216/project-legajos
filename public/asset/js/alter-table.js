// Selecciona los botones
const btnProf = document.getElementById("btn-prof");
const btnTec = document.getElementById("btn-tec");

// Función para alternar el estilo de los botones
function seleccionarBoton(botonSeleccionado) {
    // Remueve la clase 'selected' de ambos botones
    btnProf.classList.remove("selected");
    btnTec.classList.remove("selected");

    // Agrega la clase 'selected' solo al botón que fue seleccionado
    botonSeleccionado.classList.add("selected");
}

// Agrega eventos a los botones
btnProf.addEventListener("click", () => {
    seleccionarBoton(btnProf);
    mostrarProfesorado();
});

btnTec.addEventListener("click", () => {
    seleccionarBoton(btnTec);
    mostrarTecnicatura();
});

// Muestra las imágenes de profesorado por defecto
mostrarProfesorado();





// // Selecciona los botones
// const btnProf = document.getElementById("btn-prof");
// const btnTec = document.getElementById("btn-tec");

// Función para mostrar y ocultar las imágenes
function mostrarProfesorado() {
    // IDs de las imágenes a mostrar
    const ids = ["image-1", "image-2", "image-3", "image-4", "image-5", "image-6"];
    mostrarOcultarImagenes(ids);
}

function mostrarTecnicatura() {
    // IDs de las imágenes a mostrar
    const ids = ["image-1", "image-2", "image-3", "image-4", "image-7", "image-8"];
    mostrarOcultarImagenes(ids);
}

// Función auxiliar para manejar la visibilidad
function mostrarOcultarImagenes(idsAMostrar) {
// Oculta todas las imágenes primero
    const todasLasImagenes = document.querySelectorAll(".image-box");
    todasLasImagenes.forEach(img => img.style.display = "none");
    
    // Muestra solo las imágenes especificadas
    idsAMostrar.forEach(id => {
        const img = document.getElementById(id);
        if (img) img.style.display = "block";
    });
}

// Agrega eventos a los botones
btnProf.addEventListener("click", mostrarProfesorado);
btnTec.addEventListener("click", mostrarTecnicatura);

// // Inicialmente muestra las imágenes de profesorado por defecto
// mostrarProfesorado();


