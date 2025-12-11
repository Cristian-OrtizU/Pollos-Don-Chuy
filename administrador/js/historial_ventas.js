document.addEventListener('DOMContentLoaded', function () {
    const tablaHistorial = document.getElementById('tablaHistorialVentas').getElementsByTagName('tbody')[0];
    const gananciaTotal = document.getElementById('gananciaTotal');

    const fechaInicioInput = document.getElementById('fechaInicio');
    const fechaFinInput = document.getElementById('fechaFin');
    const btnBuscar = document.getElementById('btnBuscarHistorial');

    function cargarHistorial() {
        const fechaInicio = fechaInicioInput.value;
        const fechaFin = fechaFinInput.value;

        const formData = new FormData();
        formData.append('fecha_inicio', fechaInicio);
        formData.append('fecha_fin', fechaFin);

        fetch('historial/historial_ventas.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            tablaHistorial.innerHTML = '';
            data.ventas.forEach(venta => {
                const fila = document.createElement('tr');
                fila.innerHTML = `
                    <td>${venta.id}</td>
                    <td>${venta.nombre_cliente}</td>
                    <td>${venta.productos_comprados}</td>
                    <td>$${venta.total}</td>
                    <td>${venta.fecha_entrega}</td>
                `;
                tablaHistorial.appendChild(fila);
            });

            gananciaTotal.textContent = `$${data.ganancias.toFixed(2)}`;
        })
        .catch(err => console.error(err));
    }

    btnBuscar.addEventListener('click', cargarHistorial);

    // Cargar historial por defecto al entrar
    cargarHistorial();
});
