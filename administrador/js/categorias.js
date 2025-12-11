document.addEventListener('DOMContentLoaded', () => {
  const tablaCategorias = document.getElementById('tablaCategoriasBody');
  const formCategorias = document.querySelector('#categorias form');
  const nombreInput = document.getElementById('nombreCategoria');
  const imagenInput = document.getElementById('categoriaImagen');
  const idInput = document.createElement('input');
  idInput.type = 'hidden';
  idInput.id = 'categoriaId';
  formCategorias.appendChild(idInput);

  const btnAgregar = formCategorias.querySelector('button[type="submit"]');
  const btnEditar = formCategorias.querySelector('button:nth-of-type(2)');
  const btnEliminar = formCategorias.querySelector('button:nth-of-type(3)');

  function cargarCategorias() {
    fetch('categorias/obtener_categorias.php')
      .then(response => response.json())
      .then(data => {
        tablaCategorias.innerHTML = '';
        data.forEach(cat => {
          const fila = document.createElement('tr');
          fila.innerHTML = `
            <td>${cat.id}</td>
            <td>${cat.nombre}</td>
            <td><img src="imgs/${cat.imagen}" width="50" height="50"></td>
          `;
          fila.addEventListener('click', () => {
            idInput.value = cat.id;
            nombreInput.value = cat.nombre;
          });
          tablaCategorias.appendChild(fila);
        });
      });
  }

  cargarCategorias();

  // Agregar categoría
  formCategorias.addEventListener('submit', e => {
    e.preventDefault();

    if (nombreInput.value.trim() === '') {
      alert('Por favor ingresa el nombre de la categoría.');
      return;
    }

    if (!imagenInput || !imagenInput.files.length) {
      alert('Por favor selecciona una imagen para la categoría.');
      return;
    }

    const formData = new FormData(formCategorias);
    fetch('categorias/insertar_categoria.php', {
      method: 'POST',
      body: formData
    })
      .then(response => response.text())
      .then(mensaje => {
        alert(mensaje);
        formCategorias.reset();
        idInput.value = '';
        cargarCategorias();
        if (window.cargarCategoriasDropdown) window.cargarCategoriasDropdown();
      });
  });

  // Editar categoría
  btnEditar.addEventListener('click', () => {
    if (!idInput.value) {
      alert('Selecciona una categoría para editar.');
      return;
    }

    if (nombreInput.value.trim() === '') {
      alert('Por favor ingresa el nombre de la categoría.');
      return;
    }

    // Si el usuario quiere cambiar la imagen, debe haber una imagen seleccionada
    if (imagenInput && imagenInput.files.length === 0) {
      alert('Por favor selecciona una imagen para la categoría.');
      return;
    }

    const formData = new FormData(formCategorias);
    formData.append('id', idInput.value);
    fetch('categorias/actualizar_categoria.php', {
      method: 'POST',
      body: formData
    })
      .then(response => response.text())
      .then(mensaje => {
        alert(mensaje);
        formCategorias.reset();
        idInput.value = '';
        cargarCategorias();
        if (window.cargarCategoriasDropdown) window.cargarCategoriasDropdown();
      });
  });

  // Eliminar categoría
  btnEliminar.addEventListener('click', () => {
    if (!idInput.value) {
      alert('Selecciona una categoría para eliminar.');
      return;
    }

    if (!confirm('¿Estás seguro de que deseas eliminar esta categoría?')) {
      return;
    }

    const formData = new FormData();
    formData.append('id', idInput.value);
    fetch('categorias/eliminar_categoria.php', {
      method: 'POST',
      body: formData
    })
      .then(response => response.text())
      .then(mensaje => {
        alert(mensaje);
        formCategorias.reset();
        idInput.value = '';
        cargarCategorias();
        if (window.cargarCategoriasDropdown) window.cargarCategoriasDropdown();
      });
  });
});