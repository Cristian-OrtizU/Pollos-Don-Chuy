<?php
session_start();
include "../db.php";

// Solo si está logueado
if (!isset($_SESSION["usuario_id"]) || $_SESSION["usuario_rol"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Obtén el id del usuario
$idUsuario = $_SESSION["usuario_id"];

// Obtén también el correo desde la base de datos
$sql = "SELECT correo, nombre FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$correoUsuario = $usuario["correo"];
$nombreUsuario = $usuario["nombre"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Cal+Sans&display=swap" rel="stylesheet">
  <title>Panel de administración</title>
  <style>
    body {
        background-color: #FFF176;
        color: black;
        font-family: "Cal Sans", sans-serif;
        font-style: normal;
    }

    .tab-content{
        border: 1px solid black !important;
    }

    .nav-tabs .nav-link {
        color: #222;

    }

    .nav-tabs .nav-link.active {
        background-color: #e31837!important;
        color: white !important;
        border: 1px solid black!important;
        margin-top: -1px;
        border-bottom: none !important;
    }
    
    .nav-tabs .nav-link:not(.active):hover {
        opacity: 0.6;
        transition: opacity 0.3s ease;
    }

    label {
      text-align: center;
    }

    .bg-rojo {
      background-color: #e31837;
    }

    .nav-tabs .nav-link:focus,
    .nav-tabs .nav-link.active:focus {
      outline: none !important;
      box-shadow: inset 0 -2px 0 rgba(215, 25, 32, 0.75) !important; /* Línea roja interna */
    }
  </style>
</head>

<body>
<!-- HEADER -->
<header class="bg-rojo text-white ">
  <div class="container d-flex align-items-center justify-content-between ">

    <img src="../images/logo.PNG" alt="Logo" class="img-fluid" style="height: 65px;">

    <h1 class="my-3 text-center flex-grow-1 fs-1">PANEL DE ADMINISTRACIÓN</h1>

    <div>
      <i class="bi bi-person-circle fs-1 text-white"
        id="userIcon"
        tabindex="0"
        role="button"
        data-bs-toggle="popover"
        data-bs-html="true"
        data-bs-content="#popover-content"
        data-bs-title="Usuario administrador">
      </i>
    </div>

    <div hidden>
      <div id="popover-content">
        <?php echo htmlspecialchars($correoUsuario); ?><br>
        <?php echo htmlspecialchars($nombreUsuario); ?><br>
        <button onclick="cerrarSesion()" class="btn btn-sm btn-danger mt-2">Cerrar sesión</button>
      </div>
    </div>

  </div>
</header>

<div class="container">

  <!-- Menú de pestañas -->
  <ul class="nav nav-tabs" id="adminTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="productos-tab" data-bs-toggle="tab" data-bs-target="#productos" type="button" role="tab">
        <i class="fas fa-drumstick-bite"></i> Productos
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="categorias-tab" data-bs-toggle="tab" data-bs-target="#categorias" type="button" role="tab">
        <i class="fas fa-list-ul"></i> Categorías
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="ventas-tab" data-bs-toggle="tab" data-bs-target="#ventas" type="button" role="tab">
        <i class="fas fa-calendar-check"></i> Ventas programadas
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="historial-tab" data-bs-toggle="tab" data-bs-target="#historial" type="button" role="tab">
        <i class="fas fa-clock-rotate-left"></i> Historial de ventas
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="usuarios-tab" data-bs-toggle="tab" data-bs-target="#usuarios" type="button" role="tab">
        <i class="fas fa-users"></i> Usuarios
      </button>
    </li>
  </ul>

  <!-- Contenido de pestañas -->
  <div class="tab-content p-3 border border-top-0" id="adminTabsContent">

    <!-- Productos -->
    <div class="tab-pane fade show active" id="productos" role="tabpanel">
      <h4 class="mb-3">Gestión de productos</h4>

      <form id="formProductos" enctype="multipart/form-data">

        <input type="hidden" id="productoId" name="id">  

        <!-- Fila 1: Categoría -->
        <div class="mb-3 row">
          <label for="categoriaProducto" class="col-sm-1 col-form-label">Categoría</label>
          <div class="col-sm-5">
            <select class="form-select" id="categoriaProducto" name="categoria_id" required></select>
          </div>
        </div>

        <!-- Fila 2: Nombre y precio -->
        <div class="mb-3 row">
          <label for="nombreProducto" class="col-sm-1 col-form-label">Nombre</label>
          <div class="col-sm-5">
            <input class="form-control" type="text" id="nombreProducto" name="nombre" required>
          </div>

          <label for="precioProducto" class="col-sm-1 col-form-label">Precio</label>
          <div class="col-sm-2">
            <input class="form-control" type="number" step="0.50" id="precioProducto" value="0" name="precio" required>
          </div>
        </div>

        <!-- Fila 3: Descripción e Imagen -->
        <div class="mb-4 row">
          <label for="descripcionProducto" class="col-sm-1 col-form-label">Descripción</label>
          <div class="col-sm-5">
            <textarea class="form-control" id="descripcionProducto" name="descripcion" rows="3"></textarea>
          </div>
          
          <label for="productoImagen" class="col-sm-1 col-form-label">Imagen</label>
          <div class="col-sm-5">
            <input class="form-control" type="file" id="productoImagen" name="imagen">
          </div>
        </div>

        <!-- Botones -->
        <div class="mb-3 row">
          <div class="col alto d-flex justify-content-center">
            <button type="submit" class="btn btn-warning text-white me-2">
              <i class="bi bi-plus-circle"></i> Agregar
            </button>

            <button type="button" id="btnEditarProducto" class="btn btn-warning text-white me-2">
              <i class="bi bi-pencil-square"></i> Editar
            </button>

            <button type="button" id="btnEliminarProducto" class="btn btn-danger">
              <i class="bi bi-trash3-fill"></i> Eliminar
            </button>
          </div>
        </div>
      </form>

      
      <div class="table-responsive mt-4">
        <table class="table table-bordered table-hover" id="tablaProductos">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Descripción</th>
              <th>Precio</th>
              <th>Imagen</th>
            </tr>
          </thead>
          <tbody id="tablaProductosBody"></tbody>
        </table>
      </div>

    </div>

    <!-- Categorías -->
    <div class="tab-pane fade" id="categorias" role="tabpanel">
      <h4 class="mb-3">Gestión de categorías</h4>
      <form id="formCategorias">

        <input type="hidden" id="categoriaId" name="id">
        
        <div class="mb-4 row">
          <label for="nombreCategoria" class="col-sm-1 col-form-label">Nombre</label>
          <div class="col-sm-5">
            <input type="text" class="form-control" id="nombreCategoria" name="nombre" required>
          </div>

          <label for="categoriaImagen" class="col-sm-1 col-form-label">Imagen</label>
          <div class="col-sm-5">
            <input class="form-control" type="file" id="categoriaImagen" name="imagen">
          </div>
        </div>
        
        <!-- Botones -->
        <div class="mb-3 row">
          <div class="col alto d-flex justify-content-center">
            <button type="submit" class="btn btn-warning text-white me-2">
              <i class="bi bi-plus-circle"></i> Agregar
            </button>

            <button type="button" class="btn btn-warning text-white me-2">
              <i class="bi bi-pencil-square"></i> Editar
            </button>

            <button type="button" class="btn btn-danger">
              <i class="bi bi-trash3-fill"></i> Eliminar
            </button>
          </div>
        </div>
      </form>


      <!-- Tabla de categorías -->
      <div class="table-responsive mt-4">
        <table class="table table-bordered table-hover" id="tablaCategorias">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Imagen</th>
            </tr>
          </thead>
          <tbody id="tablaCategoriasBody">
            <!-- Cargada dinámicamente -->
          </tbody>
        </table>
      </div>
    </div>

    <!-- Ventas Programadas -->
    <div class="tab-pane fade" id="ventas" role="tabpanel">
      <h4 class="mb-3">Ventas programadas</h4>
      

        <div class="mb-3 row">
          <div class="col alto d-flex justify-content-center">
            <label for="buscarPedido" class="col-sm-2 col-form-label">Buscar cliente:</label>
            <div class="col-sm-4">
              <!-- Campo de búsqueda -->
              <input type="text" class="form-control" id="buscarPedido" placeholder="Buscar por nombre de cliente" />
            </div>
          </div>
        </div>


      <div class="table-responsive mt-4">
        <table class="table table-bordered table-hover" id="Ventasprogramadas">
          <thead class="table-dark">
              <tr>
                  <th>ID</th>
                  <th>Cliente</th>
                  <th>Correo</th>
                  <th>Teléfono</th>
                  <th>Dirección</th>
                  <th>Forma de Pago</th>
                  <th>Fecha Pedido</th>
                  <th>Fecha Entrega</th>
                  <th>Acciones</th>
              </tr>
          </thead>
            <tbody id="tablaVentasProgramadasBody">
                <!-- Aquí se llenarán los pedidos programados -->
            </tbody>
        </table>
      </div>
    </div>

    <!-- Historial de Ventas -->
    <div class="tab-pane fade" id="historial" role="tabpanel">
      <h4 class="mb-3">Historial de ventas</h4>

      <form>
        <div class="mb-3 row">
          <div class="col alto d-flex justify-content-center">
          
            <label for="fechaInicio" class="col-sm-2 col-form-label">Fecha inicial:</label>
            <div class="col-sm-3">
              <input class="form-control" type="date" id="fechaInicio" name="Fecha_Inicial" required>
            </div>
            
            <label for="fechaFin" class="col-sm-2 col-form-label">Fecha final:</label>
            <div class="col-sm-3">
              <input class="form-control" type="date" id="fechaFin" name="Fecha_Final" required>
            </div>
            
            <div class="col-sm-2 alto d-flex justify-content-center">
              <button class="btn btn-warning text-white" id="btnBuscarHistorial">Buscar</button>
            </div>

          </div>
        </div>
      </form>

      <div class="mb-2 row">
          <div class="col alto d-flex justify-content-center">
            <p class="fs-5">Ganancia durante el periodo de tiempo: <span id="gananciaTotal">$0.00</span></p>
          </div>  
      </div>

      <div class="table-responsive mt-0">
        <table class="table table-bordered table-hover" id="Ventasprogramadas">
          <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Productos comprados</th>
                <th>Total</th>
                <th>Fecha de entrega</th>
              </tr>
            </thead>
            <tbody>
                <!-- Aquí se cargan los datos dinámicamente -->
            </tbody>
        </table>
      </div>
    </div>
    
    <!-- Control de Usuarios -->
    <div class="tab-pane fade" id="usuarios" role="tabpanel">
      <h4 class="mb-3">Gestión de usuarios</h4>
      <form id="formUsuarios">

        <input type="hidden" id="id">

        <div class="mb-4 row">
          <label for="nombre" class="col-sm-1 col-form-label">Nombre</label>
          <div class="col-sm-3">
            <input type="text" class="form-control" id="nombre" name="nombre" required>
          </div>

          <label for="correo" class="col-sm-1 col-form-label">Correo</label>
          <div class="col-sm-3">
            <input type="email" class="form-control" id="correo" name="correo" required>
          </div>

          <label for="contraseña" class="col-sm-1 col-form-label">Contraseña</label>
          <div class="col-sm-3">
            <input type="password" class="form-control" id="contraseña" name="contrasena" required>
          </div>
        </div>
        <div class="mb-3 row">
        <div class="col alto d-flex justify-content-center">
          <button type="submit" id="btnAgregar" class="btn btn-warning text-white me-2">
            <i class="fas fa-user-plus"></i> Agregar
          </button>
          <button type="button" id="btnActualizar" class="btn btn-warning text-white me-2">
            <i class="fas fa-user-edit"></i> Editar
          </button>
          <button type="button" id="btnEliminar" class="btn btn-danger">
            <i class="fas fa-user-times"></i> Eliminar
          </button>
        </div>
      </form>


      <div class="table-responsive mt-4">
        <table class="table table-bordered table-hover" id="Ventasprogramadas">
          <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
            </tr>
          </thead>
          <tbody id="tablaUsuarios">

          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

<script src="../js/bootstrap.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    const popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
      let config = {
        trigger: 'focus' // con esto se cierra al hacer clic fuera
      };
      if (popoverTriggerEl.dataset.bsHtml === 'true') {
        const contentElement = document.querySelector(popoverTriggerEl.dataset.bsContent);
        config.content = contentElement;
        config.html = true;
        config.title = popoverTriggerEl.getAttribute('data-bs-title');
      }
      return new bootstrap.Popover(popoverTriggerEl, config);
    });
  });

  function cerrarSesion() {
    window.location.href = '../login.php';
  }
</script>

<script src="js/global.js"></script>
<script src="js/productos.js"></script>
<script src="js/categorias.js"></script>
<script src="js/ventasProgramadas.js"></script>
<script src="js/historial_ventas.js"></script>
<script src="js/usuarios.js"></script>

</body>
</html>
