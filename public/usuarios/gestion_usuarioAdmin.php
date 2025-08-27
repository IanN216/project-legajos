<?php 
    require 'header.php';
    include 'crud_usuarios.php';    
    $roles = obtenerRoles($pdo);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="../asset/css/lista_postulantes.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,700;1,500&display=swap" rel="stylesheet">
    <style>
        #crear-usuario input, select, button{
            padding: 10px;
        }
    </style>
</head>

<body>
    <h2>Crear Usuario</h2>
    <form id="crearUsuarioForm" method="POST">

        <div id="crear-usuario">
            <input type="number" name="dni" placeholder="DNI" required>
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <!-- Modificar el campo de selección de roles -->
        <select name="role_id" required>
            <option value="">Seleccionar rol</option>
            <?php foreach ($roles as $rol): ?>
                <option value="<?php echo $rol['id_role']; ?>"><?php echo $rol['role']; ?></option>
            <?php endforeach; ?>
        </select>
        <!-- <input type="number" name="role_id" placeholder="ID Rol" required> -->
        <button type="submit" name="crear">Crear</button>
        <button type="button" id="limpiarFormulario">Limpiar</button> <!-- Botón de limpiar -->
    </form>

    <div id="mensaje"></div> <!-- Mensajes de éxito o error -->

    <h2>Lista de Usuarios</h2>
    <div id="listaUsuarios">
        <!-- Aquí se cargarán los usuarios dinámicamente -->
    </div>
</body>

<script>
        //scrip para separar.
        // Función para hacer solicitudes AJAX
        function enviarSolicitud(url, datos, callback) {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', url, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    callback(xhr.responseText); // Llama al callback con la respuesta
                }
            };
            xhr.send(datos);
        }

        // Función para serializar los datos del formulario
        function serializarFormulario(form) {
            var elementos = form.elements;
            var datos = [];
            for (var i = 0; i < elementos.length; i++) {
                if (elementos[i].name) {
                    datos.push(encodeURIComponent(elementos[i].name) + '=' + encodeURIComponent(elementos[i].value));
                }
            }
            return datos.join('&');
        }

        // Función para cargar la lista de usuarios
        function cargarUsuarios() {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'obtener_usuariosAdmin.php', true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById('listaUsuarios').innerHTML = xhr.responseText; // Cargar usuarios
                    agregarEventosFormularios(); // Agregar eventos a los formularios de edición y borrado
                }
            };
            xhr.send();
        }
        
        // Manejo del formulario de edición y borrado
        document.querySelectorAll('.editarBorrarForm').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Obtener el botón que fue presionado (editar o borrar)
            var accion = form.querySelector('button[type="submit"][clicked=true]').value;

            // Serializar los datos del formulario
            var formData = new FormData(form);
            formData.append('accion', accion); // Añadir la acción (editar o borrar)

            // Crear los datos a enviar en formato de URLSearchParams
            var datos = new URLSearchParams();
            formData.forEach(function(value, key) {
                datos.append(key, value);
            });

            // Enviar solicitud AJAX
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'crud_usuarios.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (xhr.status === 200) {
                    // Mostrar mensaje de éxito o error
                    document.getElementById('mensaje').textContent = xhr.responseText;

                    // Recargar la lista de usuarios después de editar o borrar
                    cargarUsuarios();
                }
            };

            xhr.send(datos.toString());
        });

        // Asignar un atributo para saber qué botón fue presionado
        form.querySelectorAll('button[type="submit"]').forEach(function(button) {
            button.addEventListener('click', function() {
                // Marcar qué botón fue presionado
                form.querySelectorAll('button[type="submit"]').forEach(function(btn) {
                    btn.removeAttribute('clicked');
                });
                button.setAttribute('clicked', true);
            });
        });
    });



        // Manejo del formulario de creación de usuario
        document.getElementById('crearUsuarioForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Evita el envío estándar del formulario
            var datos = serializarFormulario(this);
            enviarSolicitud('crud_usuarios.php', datos + '&crear=true', function(respuesta) {
                document.getElementById('mensaje').innerHTML = respuesta; // Mostrar mensaje de éxito o error
                cargarUsuarios(); // Recargar la lista de usuarios
            });
        });

        // Cargar usuarios cuando se cargue la página
        document.addEventListener('DOMContentLoaded', cargarUsuarios);


    // Función para limpiar el formulario de creación de usuario
        document.getElementById('limpiarFormulario').addEventListener('click', function() {
        document.getElementById('crearUsuarioForm').reset(); // Limpia todos los campos del formulario
    });
</script>

</html>
