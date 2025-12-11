// Mostrar modal al hacer clic en btnOrdenar
document.getElementById('btnOrdenar')?.addEventListener('click', function (e) {
  e.preventDefault();
  var modal = new bootstrap.Modal(document.getElementById('modalDireccion'));
  modal.show();
});

// Validar cerrar el modal al hacer clic fuera (Bootstrap ya lo gestiona, pero por si acaso)
window.addEventListener('click', function (e) {
  const modal = document.getElementById('modalDireccion');
  if (e.target === modal) {
    var bsModal = bootstrap.Modal.getInstance(modal);
    bsModal.hide();
  }
});

// Capturar datos de la dirección
let direccionCliente = '';
let telefonoCliente = '';
let formaPagoCliente = '';

document.getElementById('formDireccion')?.addEventListener('submit', function (e) {
  e.preventDefault();

  direccionCliente = document.getElementById('direccion').value;
  telefonoCliente = document.getElementById('telefono').value;
  formaPagoCliente = document.getElementById('formaPago').value;

  console.log("✅ Datos guardados:", {direccionCliente, telefonoCliente, formaPagoCliente});

  fetch('../funciones/guardar_direccion.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
      direccion: direccionCliente,
      telefono: telefonoCliente,
      forma_pago: formaPagoCliente
    })
  })
  .then(res => res.json())
  .then(data => {
    alert(data.mensaje);
  });
});

// Función para agregar productos al carrito
function agregarAlCarrito(id_producto, nombre, descripcion, precio, cantidad) {
  if (!direccionCliente || !telefonoCliente || !formaPagoCliente) {
    alert('Por favor ingresa tus datos de entrega antes de continuar.');
    var modal = new bootstrap.Modal(document.getElementById('modalDireccion'));
    modal.show();
    return;
  }

  fetch('../funciones/agregar_pedido.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
      id_producto: id_producto,
      nombre_cliente: sessionStorage.getItem("usuario_nombre"),
      correo_cliente: sessionStorage.getItem("usuario_correo"),
      telefono: telefonoCliente,
      direccion: direccionCliente,
      forma_de_pago: formaPagoCliente,
      nombre,
      descripcion,
      precio,
      cantidad
    })
  })
  .then(res => res.json())
  .then(data => {
    console.log("📦 Respuesta del servidor:", data);
    alert(data.mensaje);
  });
}
