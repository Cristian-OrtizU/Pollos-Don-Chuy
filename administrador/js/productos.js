// productos.js
document.addEventListener('DOMContentLoaded', () => {
  const categoriaSelect = document.getElementById('categoriaProducto');
  const tablaProductosBody = document.getElementById('tablaProductosBody');
  const formProductos = document.getElementById('formProductos');
  const nombreInput = document.getElementById('nombreProducto');
  const descripcionInput = document.getElementById('descripcionProducto');
  const precioInput = document.getElementById('precioProducto');
  const imagenInput = document.getElementById('productoImagen');
  const idInput = document.getElementById('productoId');
  const btnEditar = document.getElementById('btnEditarProducto');
  const btnEliminar = document.getElementById('btnEliminarProducto');

  // Cargar categorías en el dropdown
  cargarCategoriasDropdown();

  // Cargar productos de la categoría seleccionada
  function cargarProductos() {
    const categoriaId = categoriaSelect.value;
    tablaProductosBody.innerHTML = '';

    if (!categoriaId) {
      const fila = document.createElement('tr');
      const celda = document.createElement('td');
      celda.colSpan = 5;
      celda.textContent = 'Selecciona una categoría para ver sus productos.';
      fila.appendChild(celda);
      tablaProductosBody.appendChild(fila);
      return;
    }

    fetch(`productos/obtener_productos.php?categoria=${categoriaId}`)
      .then(res => res.json())
      .then(data => {
        if (data.length === 0) {
          const fila = document.createElement('tr');
          const celda = document.createElement('td');
          celda.colSpan = 5;
          celda.textContent = 'No hay productos en esta categoría.';
          fila.appendChild(celda);
          tablaProductosBody.appendChild(fila);
        } else {
          data.forEach(producto => {
            const fila = document.createElement('tr');

            const celdaId = document.createElement('td');
            celdaId.textContent = producto.id;
            fila.appendChild(celdaId);

            const celdaNombre = document.createElement('td');
            celdaNombre.textContent = producto.nombre;
            fila.appendChild(celdaNombre);

            const celdaDescripcion = document.createElement('td');
            celdaDescripcion.textContent = producto.descripcion;
            fila.appendChild(celdaDescripcion);

            const celdaPrecio = document.createElement('td');
            celdaPrecio.textContent = producto.precio;
            fila.appendChild(celdaPrecio);

            const celdaImagen = document.createElement('td');
            if (producto.imagen) {
              const img = document.createElement('img');
              img.src = `imgs/${producto.imagen}`;
              img.alt = producto.nombre;
              img.width = 50;
              celdaImagen.appendChild(img);
            } else {
              celdaImagen.textContent = 'Sin imagen';
            }
            fila.appendChild(celdaImagen);

            // Evento para seleccionar producto
            fila.addEventListener('click', () => {
              idInput.value = producto.id;
              nombreInput.value = producto.nombre;
              descripcionInput.value = producto.descripcion;
              precioInput.value = producto.precio;

              // Corregir el dropdown: asegúrate de que el valor exista en las opciones
              const option = Array.from(categoriaSelect.options).find(opt => opt.value === producto.categoria_id);
              if (option) {
                categoriaSelect.value = producto.categoria_id;
              }
            });


            tablaProductosBody.appendChild(fila);
          });
        }
      })
      .catch(err => console.error(err));
  }

  // Cuando cambia la categoría, carga los productos
  categoriaSelect.addEventListener('change', cargarProductos);

  // Agregar producto
  formProductos.addEventListener('submit', e => {
    e.preventDefault();

    if (!nombreInput.value.trim() || !descripcionInput.value.trim() || !precioInput.value.trim() || !categoriaSelect.value || !imagenInput.files.length) {
      alert('Por favor llena todos los campos, incluyendo la imagen.');
      return;
    }

    const formData = new FormData(formProductos);
    fetch('productos/insertar_producto.php', {
      method: 'POST',
      body: formData
    })
      .then(res => res.text())
      .then(msg => {
        alert(msg);
        formProductos.reset();
        idInput.value = '';
        cargarProductos();
      });
  });

  // Editar producto
  btnEditar.addEventListener('click', () => {
    if (!idInput.value) {
      alert('Selecciona un producto para editar.');
      return;
    }

    if (!nombreInput.value.trim() || !descripcionInput.value.trim() || !precioInput.value.trim() || !categoriaSelect.value) {
      alert('Por favor llena todos los campos.');
      return;
    }

    const formData = new FormData(formProductos);
    formData.append('id', idInput.value);

    fetch('productos/actualizar_producto.php', {
      method: 'POST',
      body: formData
    })
      .then(res => res.text())
      .then(msg => {
        alert(msg);
        formProductos.reset();
        idInput.value = '';
        cargarProductos();
      });
  });

  // Eliminar producto
  btnEliminar.addEventListener('click', () => {
    if (!idInput.value) {
      alert('Selecciona un producto para eliminar.');
      return;
    }

    if (!confirm('¿Estás seguro de que deseas eliminar este producto?')) {
      return;
    }

    const formData = new FormData();
    formData.append('id', idInput.value);

    fetch('productos/eliminar_producto.php', {
      method: 'POST',
      body: formData
    })
      .then(res => res.text())
      .then(msg => {
        alert(msg);
        formProductos.reset();
        idInput.value = '';
        cargarProductos();
      });
  });

  // Inicial
  cargarProductos();
});

