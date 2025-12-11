// global.js
function cargarCategoriasDropdown() {
  const categoriaSelect = document.getElementById('categoriaProducto');
  if (!categoriaSelect) return;

  fetch('categorias/obtener_categorias.php')
    .then(res => res.json())
    .then(data => {
      categoriaSelect.innerHTML = '<option value="">Selecciona una categoría</option>';
      data.forEach(cat => {
        const option = document.createElement('option');
        option.value = cat.id;
        option.textContent = cat.nombre;
        categoriaSelect.appendChild(option);
      });
    })
    .catch(err => console.error(err));
}
