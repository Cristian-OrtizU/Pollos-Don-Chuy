document.addEventListener('DOMContentLoaded', function () {
    cargarVentasProgramadas(); // Cargar todo al inicio

    const buscador = document.getElementById('buscarPedido');

    // Detectar Enter en el campo de búsqueda
    buscador.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const nombre = this.value.trim();
            buscarPorNombre(nombre);
        }
    });
});

// Nueva función para buscar pedidos por nombre
function buscarPorNombre(nombre) {
    fetch(`ventasprogramadas/obtener_ventas_programadas.php?nombre=${encodeURIComponent(nombre)}`)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('tablaVentasProgramadasBody');
            tbody.innerHTML = '';

            data.forEach(pedido => {
                const fila = document.createElement('tr');

                fila.innerHTML = `
                    <td>${pedido.id}</td>
                    <td>${pedido.nombre_cliente}</td>
                    <td>${pedido.correo_cliente}</td>
                    <td>${pedido.telefono}</td>
                    <td>${pedido.direccion}</td>
                    <td>${pedido.forma_de_pago}</td>
                    <td>${pedido.fecha_pedido}</td>
                    <td>${pedido.fecha_entrega}</td>
                    <td>
                        <button class="finalizar-btn" data-id="${pedido.id}">Finalizar</button>
                    </td>
                `;

                tbody.appendChild(fila);
            });

            agregarEventosFinalizar();
        })
        .catch(error => console.error('Error:', error));
}

