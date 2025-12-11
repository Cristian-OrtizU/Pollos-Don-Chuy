<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Gestión de Categorías</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <h2>Categorías</h2>
  <form id="categoriaForm">
    <input type="hidden" id="id_categoria">
    <label>Nombre:</label>
    <input type="text" id="nombre_categoria">
    <button type="button" onclick="insertarCategoria()">Insertar</button>
    <button type="button" onclick="actualizarCategoria()">Actualizar</button>
    <button type="button" onclick="eliminarCategoria()">Eliminar</button>
  </form>

  <table border="1" id="tablaCategorias">
    <thead><tr><th>ID</th><th>Nombre</th></tr></thead>
    <tbody></tbody>
  </table>

  <script>
    function cargarCategorias() {
      fetch("obtener_categorias.php")
        .then(res => res.json())
        .then(data => {
          const tbody = document.querySelector("#tablaCategorias tbody");
          tbody.innerHTML = "";
          data.forEach(c => {
            const row = document.createElement("tr");
            row.innerHTML = `<td>${c.id}</td><td>${c.nombre}</td>`;
            row.onclick = () => {
              document.getElementById("id_categoria").value = c.id;
              document.getElementById("nombre_categoria").value = c.nombre;
            };
            tbody.appendChild(row);
          });
        });
    }

    function insertarCategoria() {
      const nombre = document.getElementById("nombre_categoria").value;
      fetch("insertar_categoria.php", {
        method: "POST",
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ nombre })
      }).then(() => cargarCategorias());
    }

    function actualizarCategoria() {
      const id = document.getElementById("id_categoria").value;
      const nombre = document.getElementById("nombre_categoria").value;
      fetch("actualizar_categoria.php", {
        method: "POST",
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ id, nombre })
      }).then(() => cargarCategorias());
    }

    function eliminarCategoria() {
      const id = document.getElementById("id_categoria").value;
      fetch("eliminar_categoria.php", {
        method: "POST",
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ id })
      }).then(() => cargarCategorias());
    }

    document.addEventListener("DOMContentLoaded", cargarCategorias);
  </script>
</body>
</html>
