document.addEventListener('DOMContentLoaded', () => {
    obtenerUsuarios();

    const form = document.getElementById('formUsuarios');
    const id = document.getElementById('id');
    const nombre = document.getElementById('nombre');
    const correo = document.getElementById('correo');
    const contraseña = document.getElementById('contraseña');
    const btnActualizar = document.getElementById('btnActualizar');
    const btnEliminar = document.getElementById('btnEliminar');

    form.addEventListener('submit', e => {
        e.preventDefault();
        if (nombre.value && correo.value && contraseña.value) {
            const datos = new FormData();
            datos.append('nombre', nombre.value);
            datos.append('correo', correo.value);
            datos.append('contraseña', contraseña.value);

            fetch('usuarios/agregar_usuario.php', { method: 'POST', body: datos })
                .then(r => r.text())
                .then(alerta => {
                    alert(alerta);
                    form.reset();
                    obtenerUsuarios();
                });
        } else {
            alert('Todos los campos son obligatorios para agregar un usuario.');
        }
    });

    btnActualizar.addEventListener('click', () => {
        if (id.value && nombre.value && correo.value) {
            const datos = new FormData();
            datos.append('id', id.value);
            datos.append('nombre', nombre.value);
            datos.append('correo', correo.value);
            datos.append('contraseña', contraseña.value); // Puede estar vacío

            fetch('usuarios/actualizar_usuario.php', { method: 'POST', body: datos })
                .then(r => r.text())
                .then(alerta => {
                    alert(alerta);
                    form.reset();
                    obtenerUsuarios();
                });
        } else {
            alert('Debes seleccionar un usuario y llenar los campos necesarios.');
        }
    });

    btnEliminar.addEventListener('click', () => {
        if (id.value) {
            if (confirm('¿Estás seguro de eliminar este usuario?')) {
                const datos = new FormData();
                datos.append('id', id.value);

                fetch('usuarios/eliminar_usuario.php', { method: 'POST', body: datos })
                    .then(r => r.text())
                    .then(alerta => {
                        alert(alerta);
                        form.reset();
                        obtenerUsuarios();
                    });
            }
        } else {
            alert('Selecciona un usuario para eliminar.');
        }
    });

    function obtenerUsuarios() {
        fetch('usuarios/obtener_usuarios.php')
            .then(r => r.json())
            .then(data => {
                const tbody = document.getElementById('tablaUsuarios');
                tbody.innerHTML = '';
                data.forEach(usuario => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${usuario.id}</td>
                        <td>${usuario.nombre}</td>
                        <td>${usuario.correo}</td>
                    `;
                    tr.addEventListener('click', () => {
                        id.value = usuario.id;
                        nombre.value = usuario.nombre;
                        correo.value = usuario.correo;
                        contraseña.value = ''; // Dejar en blanco
                    });
                    tbody.appendChild(tr);
                });
            });
    }
});