// Inicializar AOS
AOS.init();

// Mostrar modal de dirección al hacer clic en "Ordenar"
document.getElementById('btnOrdenar').addEventListener('click', function (e) {
  e.preventDefault();
  document.getElementById('modalDireccion').style.display = 'block';
});

// Cerrar modal si se da clic fuera del contenido
window.addEventListener('click', function (e) {
  const modal = document.getElementById('modalDireccion');
  if (e.target === modal) {
    modal.style.display = 'none';
  }
});

// Enviar formulario de dirección
document.getElementById('formDireccion').addEventListener('submit', function(e) {
  e.preventDefault();

  const direccion = document.getElementById('direccion').value;
  const telefono = document.getElementById('telefono').value;
  const formaPago = document.getElementById('formaPago').value;

  fetch('../../Menu/funciones/guardar_direccion.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ direccion, telefono, forma_pago: formaPago })
  })
  .then(response => response.json())
  .then(data => {
    alert(data.mensaje);  // Muestra el mensaje de éxito o error

    // Si todo bien, cerrar modal
    if (data.mensaje.includes('✅')) {
      const modal = bootstrap.Modal.getInstance(document.getElementById('modalDireccion'));
      modal.hide();
    }
  })
  .catch(error => {
    console.error('Error:', error);
  });
});



