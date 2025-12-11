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

// Obtener categorías
$sql_categorias = "SELECT * FROM categorias";
$result_categorias = $conn->query($sql_categorias);

// Obtener productos por categoría o todos
if (isset($_GET['id'])) {
    $id_categoria = intval($_GET['id']);
    $sql_productos = "SELECT * FROM productos WHERE categoria = $id_categoria";
} else {
    $sql_productos = "SELECT * FROM productos";
}
$result_productos = $conn->query($sql_productos);
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pollos Don Chuy</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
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

    </div>
  </div>

  <?php include('../vistas/modales.php'); ?>

  <!-- Navegación -->
   <div class="navegacion">
  <a href="#" id="btnOrdenar" class="btn">Ordenar</a>
  <a href="/PROYECTO/Menu/vistas/index.php" class="btn">Menú</a>
  <a href="/PROYECTO/Promos/vistas/index.php" class="btn">Promos</a>
  <a href="/PROYECTO/Footer/contacto.php" class="btn">Contacto</a>
  <a href="/PROYECTO/Galeria/vistas/index.php" class="btn">Galeria</a>
</div>
<section class="galeria py-5">
  <div class="container">
    <h2 class="text-center mb-5" data-aos="fade-up">Galería de Pollos Don Chuy</h2>
    <div class="row g-4">
      <div class="col-sm-6 col-md-4" data-aos="zoom-in">
        <div class="galeria-item">
          <img src="../img/Galeria.jpg" class="img-fluid rounded shadow galeria-img" alt="Imagen 1">
        </div>
      </div>
      <div class="col-sm-6 col-md-4" data-aos="zoom-in">
        <div class="galeria-item">
          <img src="../img/Galeria 2.jpg" class="img-fluid rounded shadow galeria-img" alt="Imagen 2">
        </div>
      </div>
      <div class="col-sm-6 col-md-4" data-aos="zoom-in">
        <div class="galeria-item">
          <img src="../img/Galeria 3.jpg" class="img-fluid rounded shadow galeria-img" alt="Imagen 3">
        </div>
      </div>
      <div class="col-sm-6 col-md-4" data-aos="zoom-in">
        <div class="galeria-item">
          <img src="../img/Galeria 4.jpg" class="img-fluid rounded shadow galeria-img" alt="Imagen 4">
        </div>
      </div>
      <div class="col-sm-6 col-md-4" data-aos="zoom-in">
        <div class="galeria-item">
          <img src="../img/Galeria 5.jpg" class="img-fluid rounded shadow galeria-img" alt="Imagen 5">
        </div>
      </div>
      <div class="col-sm-6 col-md-4" data-aos="zoom-in">
        <div class="galeria-item">
          <img src="../img/Galeria 6.jpg" class="img-fluid rounded shadow galeria-img" alt="Imagen 6">
        </div>
      </div>
      <div class="col-sm-6 col-md-4" data-aos="zoom-in">
        <div class="galeria-item">
          <img src="../img/Galeria 7.jpg" class="img-fluid rounded shadow galeria-img" alt="Imagen 7">
        </div>
      </div>
      <div class="col-sm-6 col-md-4" data-aos="zoom-in">
        <div class="galeria-item">
          <img src="../img/Galeria 8.jpg" class="img-fluid rounded shadow galeria-img" alt="Imagen 8">
        </div>
      </div>
      <div class="col-sm-6 col-md-4" data-aos="zoom-in">
        <div class="galeria-item">
          <img src="../img/Galeria 9.jpg" class="img-fluid rounded shadow galeria-img" alt="Imagen 9">
        </div>
      </div>
    </div>
  </div>
</section>


  <!-- Footer -->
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
