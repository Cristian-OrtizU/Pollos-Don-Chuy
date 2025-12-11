<?php 
session_start();

include_once("db.php"); // Primero conexión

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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    main {
  flex: 1;
    }

  html, body {
  height: 100%;
  margin: 0;
    }

    body {
      background-color: #fff176;
      color: black;
        font-family: "Cal Sans", sans-serif;
        font-style: normal;
      display: flex;
      flex-direction: column;
    }

    .barra-superior {
      background-color: red;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px;
    }

    .barra-superior img {
      height: 100px;
    }

    .barra-superior .buscador {
      flex-grow: 1;
      margin: 0 20px;
    }

    .barra-superior .buscador input {
      width: 100%;
      padding: 6px;
      border-radius: 5px;
      border: none;
    }

    p {
      text-align: justify;
    }

    .barra-superior .iconos button,
    .barra-superior .iconos a {
      margin-left: 10px;
      color: white;
      text-decoration: none;
      text-align: center;
      font-size: 0.8rem;
    }

    .navegacion {
      background-color: red;
      text-align: center;
      padding: 10px 0;
    }

    .navegacion .btn {
      color: white;
      font-weight: bold;
      font-size: 1.2rem;
      margin: 0 20px;
    }

    .resaltado {
      color: #ffca28;
      font-size: 2rem;
      text-align: center;
    }

    .sub-resaltado {
      font-size: 2rem;
      color: #6d1b7b;
      font-weight: bold;
      text-align: center;
    }

    .boton-pedido {
      background-color: orange;
      padding: 2rem;
      text-align: center;
    }

    footer {
  background-color: #c62828;
  color: white;
  font-weight: bold;
  padding: 1rem;
  margin-top: auto;
  margin-bottom: 0%;
}

.footer_bt {
  display: flex;
  justify-content: space-around; /* Centrar horizontalmente */
  margin-bottom: 1rem;
  flex: unset;
  max-width: unset;
}

.footer_bt a {
  color: white !important; /* Asegura que los enlaces sean blancos */
  font-weight: bold;
  text-decoration: none; /* Opcional: evitar el subrayado */
  text-align: left;
  padding: 0;
  background: none;
  border: none;
}

.footer_bt a:hover {
  color: #ffcccb; /* Color al pasar el cursor */
  text-decoration: underline;
}


    .iconos-redes i {
      font-size: 2rem;
      margin: 0 10px;
    }

    .bienvenida {
      color: rgb(0, 0, 0);
      font-family: 'Courier New', monospace;
    }

    .modal {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0;
      top: 0;
      width: 100vw;
      height: 100vh;
      background-color: rgba(0, 0, 0, 0.6);
    }

    .modal-contenido {
      background-color: #dcdcdc;
      margin: 5% auto;
      padding: 25px 30px;
      border-radius: 10px;
      width: 90%;
      max-width: 400px;
    }

    .modal-contenido h3 {
      text-align: center;
      margin-bottom: 20px;
      font-weight: bold;
    }

    .modal-contenido label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }

    .modal-contenido input {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border-radius: 6px;
      border: none;
      font-size: 16px;
      font-family: 'Minecraft', sans-serif;
    }

    .btn-confirmar {
      background-color: #f26522;
      color: white;
      border: none;
      padding: 10px 20px;
      margin-top: 20px;
      font-weight: bold;
      font-size: 18px;
      width: 100%;
      border-radius: 8px;
      cursor: pointer;
    }
    .iconos {
    display: flex;
    align-items: center; /* Centra verticalmente los íconos */
    gap: 1rem; /* Espacio entre íconos */
    }

/* -------------------- MEDIA QUERIES RESPONSIVAS -------------------- */

/* Teléfonos pequeños (menos de 600px) */
@media (max-width: 600px) {
  .barra-superior {
    flex-direction: column;
    align-items: flex-start;
    padding: 10px;
  }

  .barra-superior img {
    height: 60px;
  }

  .barra-superior .buscador {
    width: 100%;
    margin: 10px 0;
  }

  .barra-superior .iconos {
    width: 100%;
    display: flex;
    justify-content: space-between;
    margin-top: 10px;
  }

  .navegacion .btn {
    display: block;
    margin: 10px auto;
    font-size: 1rem;
  }

  .resaltado,
  .sub-resaltado {
    font-size: 1.5rem;
  }

  .boton-pedido {
    padding: 1rem;
  }

  .modal-contenido {
    width: 95%;
  }

  .footer_bt {
    flex-direction: column;
    align-items: flex-start;
  }

  .footer_bt a {
    margin-bottom: 10px;
  }

  .iconos-redes i {
    font-size: 1.5rem;
  }
}

/* Tabletas (601px a 1024px) */
@media (min-width: 601px) and (max-width: 1024px) {
  .barra-superior img {
    height: 80px;
  }

  .barra-superior .buscador {
    margin: 0 10px;
  }

  .navegacion .btn {
    font-size: 1.1rem;
    margin: 0 10px;
  }

  .resaltado,
  .sub-resaltado {
    font-size: 1.8rem;
  }

  .footer_bt {
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
  }

  .iconos-redes i {
    font-size: 1.8rem;
  }
}

/* Laptops (1025px en adelante) */
@media (min-width: 1025px) {
  .barra-superior .buscador {
    max-width: 400px;
  }

  .navegacion .btn {
    font-size: 1.2rem;
  }

  .resaltado,
  .sub-resaltado {
    font-size: 2rem;
  }
}

  </style>
</head>
<body>

  <!-- Barra superior -->
  <div class="barra-superior"> <!-- iniciaaaa -->
    <a href="/PROYECTO/Inicio/vistas/index.php">
        <img src="/PROYECTO/Images/Logo.png" alt="Logo">
    </a>

   
    <!-- Íconos de usuario y carrito -->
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

<!-- Modal del carrito -->
<div class="modal fade" id="ventanaCarrito" tabindex="-1" aria-labelledby="tituloCarrito" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white encabezado-carrito">
        <h5 class="modal-title" id="tituloCarrito">Tu Carrito</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body cuerpo-carrito">

        <!-- Producto ejemplo -->
        <div class="producto-carrito d-flex justify-content-between align-items-center border-bottom py-2">
          <div>
            <h6 class="mb-0">Pollo Asado</h6>
            <small>Cantidad: 1</small>
          </div>
          <span>$120.00</span>
        </div>

        <!-- Otro producto -->
        <div class="producto-carrito d-flex justify-content-between align-items-center border-bottom py-2">
          <div>
            <h6 class="mb-0">Boneless</h6>
            <small>Cantidad: 2</small>
          </div>
          <span>$180.00</span>
        </div>

        <!-- Total -->
        <div class="total-carrito mt-3 text-end">
          <strong>Total: $300.00</strong>
        </div>
      </div>
      <div class="modal-footer pie-carrito">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Seguir Comprando</button>
        <button class="btn btn-danger">Finalizar Pedido</button>
      </div>
    </div>
  </div>
</div>

  </div> <!-- terminaaaaa -->

  <!-- Navegación -->
 <div class="navegacion">
  <a href="/PROYECTO/Menu/vistas/index.php" class="btn">Menú</a>
  <a href="/PROYECTO/Promos/vistas/index.php" class="btn">Promos</a>
  <a href="/PROYECTO/Footer/contacto.php" class="btn">Contacto</a>
  <a href="/PROYECTO/Galeria/vistas/index.php" class="btn">Galeria</a>
</div>

<!-- Sección Contacto -->
<!-- Sección de Contacto con imagen y formulario -->
<div class="container my-5">
  <div class="row d-flex align-items-stretch">
    
    <!-- Columna izquierda con imagen y datos -->
    <div class="col-md-6 p-4 text-white h-100" style="background-color: #c62828; font-family: 'Courier New', monospace;">
      <div class="mb-3">
        <img src="/PROYECTO/Images/POLLITO.jpg" alt="Imagen contacto" class="img-fluid rounded">
      </div>
      <h3 class="fw-bold">¡CONTÁCTANOS!</h3>
      <p><strong>Pollos Don Chuy</strong></p>
      <p>
        Calle Sabor Tradicional #123<br>
        Col. Buen Gusto, Ciudad Mexicana<br>
        Tel: (123) 456-7890<br>
        WhatsApp: (123) 456-7891<br>
        Email: contacto@pollosdonchuy.com<br>
        Horarios: 10:00 - 20:00 hrs, Lunes a Domingo
      </p>
      <p>¿Tienes dudas o sugerencias?<br>
        ¡Escríbenos por WhatsApp!
      </p>
      <a href="https://wa.me/1234567891" class="btn btn-success fw-bold">Escríbenos en WhatsApp</a>
    </div>

    <!-- Columna derecha con el formulario -->
    <div class="col-md-6 p-4 h-100" style="background-color: #fff176; font-family: 'Courier New', monospace;">
      <h3 class="text-center fw-bold mb-4">Formulario de contacto</h3>
      <form>
        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre</label>
          <input type="text" class="form-control" id="nombre" placeholder="Ingresa tu nombre">
        </div>
        <div class="mb-3">
          <label for="correo" class="form-label">Email</label>
          <input type="email" class="form-control" id="correo" placeholder="Ingresa tu correo">
        </div>
        <div class="mb-3">
          <label for="asunto" class="form-label">Asunto</label>
          <input type="text" class="form-control" id="asunto" placeholder="Asunto del mensaje">
        </div>
        <div class="mb-3">
          <label for="mensaje" class="form-label">Mensaje</label>
          <textarea class="form-control" id="mensaje" rows="5" placeholder="Escribe tu mensaje aquí..."></textarea>
        </div>
        <div class="text-center">
          <button type="submit" class="btn btn-danger fw-bold">Enviar</button>
        </div>
      </form>
    </div>

  </div>
</div>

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
  <script>AOS.init();</script>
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
