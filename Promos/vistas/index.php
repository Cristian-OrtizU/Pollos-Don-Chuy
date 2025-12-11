<?php 
session_start();

include_once("../funciones/db.php"); // Primero conexión
include_once("../funciones/obtener_productos.php");

// Validar sesión y rol
if (!isset($_SESSION["usuario_id"]) || ($_SESSION["usuario_rol"] ?? '') !== "cliente") {
    header("Location: ../login.html");
    exit();
}

$usuario_id = $_SESSION["usuario_id"];

// Obtener productos del carrito
$resultado_carrito = obtenerProductosDelUsuario($conn, $usuario_id);

// Opcional: Obtener datos del usuario solo si no están en sesión
if (!isset($_SESSION["usuario_correo"]) || !isset($_SESSION["usuario_nombre"])) {
    $sql = "SELECT correo, nombre FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();
    $_SESSION["usuario_correo"] = $usuario["correo"];
    $_SESSION["usuario_nombre"] = $usuario["nombre"];
    $stmt->close();
}

// Obtener solo la categoría "Promos"
$sql_categorias = "SELECT * FROM categorias WHERE nombre = 'Promos' LIMIT 1";
$result_categorias = $conn->query($sql_categorias);

if ($result_categorias && $result_categorias->num_rows > 0) {
    $row_categoria = $result_categorias->fetch_assoc();
    $id_categoria = $row_categoria['id'];

    // Obtener productos de la categoría "Promos"
    $sql_productos = "SELECT * FROM productos WHERE categoria = $id_categoria";
    $result_productos = $conn->query($sql_productos);
} else {
    // Si no hay categoría "Promos", $result_productos será false
    $result_productos = false;
}

?>





<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pollos Don Chuy</title>
  <link rel="stylesheet" href="/PROYECTO/css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Cal+Sans&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">

  <script>AOS.init();</script>
  
</head>

<body>

  <div class="barra-superior">
    <a href="/PROYECTO/Inicio/vistas/index.php">
        <img src="/PROYECTO/Images/Logo.png" alt="Logo">
    </a>
        <div class="iconos">
      <div>
      <i class="bi bi-person-circle fs-1 text-white"
        id="userIcon"
        tabindex="0"
        role="button"
        data-bs-toggle="popover"
        data-bs-html="true"
        data-bs-content="#popover-content"
        data-bs-title="Usuario">
      </i>
    </div>

    <div hidden>
      <div id="popover-content">
        <?php echo htmlspecialchars($_SESSION['usuario_correo']); ?><br>
        <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?><br>
        <button onclick="cerrarSesion()" class="btn btn-sm btn-danger mt-2">Cerrar sesión</button>
      </div>
    </div>
        <a href="#" data-bs-toggle="modal" data-bs-target="#ventanaCarrito">
            <i class="fas fa-shopping-cart fa-2x"></i>
        </a>
    </div>
  </div>

 <!-- Cerrar sesion -->
  

  <?php include('../vistas/modales.php'); ?>

  <!-- Navegación -->
 <div class="navegacion">
  <a href="#" id="btnOrdenar" class="btn">Ordenar</a>
  <a href="/PROYECTO/Menu/vistas/index.php" class="btn">Menú</a>
  <a href="/PROYECTO/Promos/vistas/index.php" class="btn">Promos</a>
  <a href="/PROYECTO/Footer/contacto.php" class="btn">Contacto</a>
  <a href="/PROYECTO/Galeria/vistas/index.php" class="btn">Galeria</a>
</div>
 <!-- Menu
  Te toca Juan -->
<div class="container my-4">
    <div class="row">
        <?php while ($row = $result_categorias->fetch_assoc()): ?>
            <div class="col-12 col-md-6 mb-3">
                <div class="card d-flex flex-row align-items-center categoria-card" data-id="<?= $row['id'] ?>">
                    <img src="../administrador/imgs/<?= $row['imagen'] ?>" alt="<?= $row['nombre'] ?>" class="img-fluid" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?= $row['nombre'] ?></h5>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<div class="container my-4">
    <h1 class="text-center mb-4">Productos</h1>
    <div class="row">
        <?php if ($result_productos && $result_productos->num_rows > 0): ?>
            <?php while ($row = $result_productos->fetch_assoc()): ?>
                <div class="col-12 col-md-6 col-lg-4 mb-4"> 
                    <div class="card h-100">
                        <img src="../../administrador/imgs/<?= $row['imagen'] ?>" alt="<?= $row['nombre'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-center"><?= $row['nombre'] ?></h5>
                            <div class="mt-auto d-flex justify-content-center">
                                <button class="btn btn-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#modal<?= $row['id'] ?>">Más información</button>
                                <button class="btn btn-danger btn-sm" onclick="agregarAlCarrito(<?= $row['id'] ?>)">Comprar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal para más información -->
                <div class="modal fade" id="modal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="modalLabel<?= $row['id'] ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalLabel<?= $row['id'] ?>"><?= $row['nombre'] ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Descripción:</strong> <?= $row['descripcion'] ?></p>
                                <p><strong>Precio:</strong> $<?= $row['precio'] ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No hay productos en esta categoría.</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="scripts.js"></script>

    

  
  <footer class="text-center mt-auto">
    <div class="iconos-redes mb-3 text-center mt-2">
<a href="https://www.instagram.com/cpollosdon/" target="_blank">
  <button class="btn "><i class="fab fa-instagram"></i></button>
</a>

<a href="https://www.facebook.com/profile.php?id=61576769493302&sk=about" target="_blank">
  <button class="btn "><i class="fab fa-facebook"></i></button>
</a>

<a href="https://www.tiktok.com/@chuy7904" target="_blank">
  <button class="btn "><i class="fab fa-tiktok"></i></button>
</a>

<a href="https://x.com/chuy_don29303" target="_blank">
  <button class="btn"><i class="fab fa-x-twitter"></i></button>
</a>

    </div>
    <div class="footer_bt mb-3">
  <a href="/PROYECTO/Footer/contacto.php">Contacto</a>
  <a href="/PROYECTO/Footer/Avisodeprivacidad.html">Aviso de Privacidad</a>
  <a href="/PROYECTO/Footer/Nosotros.html">¿Quiénes somos?</a>
  <a href="/PROYECTO/Footer/Terminos.html">Términos y Condiciones</a>
  </div>
     <p>Copyright ©2025 Pollos Don Chuy. Todos los derechos reservados.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script src="../js/funciones.js"></script>
  <script src="../js/modales.js"></script>
  <script src="../js/scripts.js"></script>
  <script>
function agregarAlCarrito(idProducto) {
  fetch(`../funciones/agregar_al_carrito.php?id=${idProducto}`)
    .then(response => response.text())
    .then(data => {
      alert(data);  // Muestra el mensaje de confirmación
    })
    .catch(error => console.error('Error:', error));
}
</script>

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
    window.location.href = '/PROYECTO/login.php';
  }
</script>


</body>
</html>
