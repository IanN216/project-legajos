function openModal(modalNumber) {
    document.getElementById('modal' + modalNumber).style.display = "block";
}

function closeModal(modalNumber) {
    document.getElementById('modal' + modalNumber).style.display = "none";
}

window.onclick = function(event) {
    if (event.target.className === 'modal') {
        event.target.style.display = "none";
    }
}

//funcion reservada para alternar las tabs de profesorado y tecnicatura
// function showTab(index) {
//         var tabs = document.querySelectorAll('.tab-buttons');
//         var buttons = document.querySelectorAll('.tab-button');
//         tabs.forEach(function(tab, i) {
//             tab.classList.toggle('active', i === index);
//         });
//         buttons.forEach(function(button, i) {
//             button.classList.toggle('active', i === index);
//         });
//     }