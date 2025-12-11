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
document.getElementById('formDireccion').addEventListener('submit', function (e) {
  e.preventDefault();
  alert("Dirección enviada correctamente.");
  document.getElementById('modalDireccion').style.display = 'none';
});

// Al hacer clic en "Haz tu pedido ahora", simula clic en "Ordenar"
document.getElementById('btnDomicilio').addEventListener('click', function() {
  document.getElementById('btnOrdenar').click();
});
