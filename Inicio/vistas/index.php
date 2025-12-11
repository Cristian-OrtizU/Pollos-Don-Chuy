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

  <div class="navegacion">
  <a href="#" id="btnOrdenar" class="btn">Ordenar</a>
  <a href="/PROYECTO/Menu/vistas/index.php" class="btn">Menú</a>
  <a href="/PROYECTO/Promos/vistas/index.php" class="btn">Promos</a>
  <a href="/PROYECTO/Footer/contacto.php" class="btn">Contacto</a>
  <a href="/PROYECTO/Galeria/vistas/index.php" class="btn">Galeria</a>
</div>




  <div class="bienvenida mt-4 text-center">
    <h1>¡Bienvenidos a Pollos Don Chuy!</h1>
    <h2 class="sub-resaltado">El Sabor que Hace la Diferencia</h2>
  </div>

  <div id="polloCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="../img/Carrusel.jpg" class="d-block w-100" alt="Pollo 1">
      </div>
      <div class="carousel-item">
        <img src="../img/Carrusel 2.jpg" class="d-block w-100" alt="Pollo 2">
      </div>
      <div class="carousel-item">
        <img src="../img/Carrusel 3.jpg" class="d-block w-100" alt="Pollo 2">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#polloCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon bg-dark rounded-circle"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#polloCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon bg-dark rounded-circle"></span>
    </button>
  </div>

  <section class="container mt-5">
  <div class="row align-items-center">
    <div class="col-md-6">
      <h2 class="fw-bold text-danger">El Mejor Pollo Crujiente de la Ciudad</h2>
      <p class="fs-5">En <strong>Pollos Don Chuy</strong> usamos solo los ingredientes más frescos y de calidad premium para crear platillos irresistibles. Nuestro pollo es marinado a la perfección y frito al momento para garantizar sabor y frescura.</p>
    </div>
    <div class="col-md-6">
      <img src="../img/Pollo crujientte.jpg" class="img-fluid rounded shadow" alt="Pollo delicioso">
    </div>
  </div>
</section>

<section class="container mt-5">
  <div class="row align-items-center">
    <div class="col-md-6 order-md-2">
      <h2 class="fw-bold text-danger">Beneficios que te Encantarán</h2>
      <ul class="fs-5">
        <li>Atención personalizada.</li>
        <li>Ingredientes frescos y de calidad.</li>
        <li>Entrega rápida y confiable.</li>
        <li>Promociones exclusivas cada semana.</li>
      </ul>
    </div>
    <div class="col-md-6 order-md-1">
      <img src="../img/Beneficios.jpg" class="img-fluid rounded shadow" alt="Beneficios CHICKEN">
    </div>
  </div>
</section>

<section class="container mt-5 text-center">
  <h2 class="fw-bold text-danger">¡Ordena Ahora y Disfruta del Sabor!</h2>
  <p class="fs-5">No te quedes con el antojo, realiza tu pedido y recibe tu pollo favorito en la puerta de tu casa.</p>
  <br>
 <button class="btn btn-danger mt-3" id="btnDomicilio">Haz tu pedido ahora</button>
</section>

  <section class="container mt-5 text-center">
  <h2 class="fw-bold text-danger">¿Dónde Estamos?</h2>
  <p class="fs-5">Visítanos en nuestra sucursal: Instituto Tecnológico Superior de Salvatierra</p>
  <div class="ratio ratio-16x9">
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3753.2497411231596!2d-100.90697469999999!3d20.1955833!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x842cc3442e93fedf%3A0x40fac664cb7638c5!2sInstituto%20Tecnol%C3%B3gico%20Superior%20de%20Salvatierra!5e0!3m2!1ses-419!2smx!4v1716907802389!5m2!1ses-419!2smx" 
      width="600" 
      height="450" 
      style="border:0;" 
      allowfullscreen="" 
      loading="lazy" 
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>
</section>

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
    window.location.href = '/PROYECTO/login.php';
  }
</script>

</body>
</html>
