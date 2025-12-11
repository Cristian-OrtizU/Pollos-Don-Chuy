<?php session_start(); ?> <!-- Mover sesión antes de cualquier salida -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Pollos Don Chuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #770000;
            color: white;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-container {
            max-width: 400px;
            margin: 0 auto;
            padding-top: 40px;
            text-align: center;
        }
        .login-logo img {
            width: 200px;
            margin-bottom: 10px;
        }
        .login-title {
            font-size: 2rem;
            font-weight: bold;
            color: #ffc107;
        }
        .login-subtitle {
            font-size: 2rem;
            font-weight: bold;
            color: #ff5722;
        }
        .login-slogan {
            font-style: italic;
            font-size: 1.1rem;
            margin-bottom: 30px;
            color: #fff3cd;
        }
        .form-control::placeholder {
            color: #000;
        }
        .btn-login {
            background-color: #000;
            color: white;
            border-radius: 20px;
            font-weight: bold;
            padding: 10px 0;
        }
        .input-group-text {
            background-color: white;
            border: none;
        }
        .form-control {
            border: none;
            border-radius: 5px;
            padding-left: 10px;
        }
        .input-group {
            background-color: white;
            border-radius: 20px;
            margin-bottom: 20px;
            overflow: hidden;
        }
        #error-message {
            color: red;
            font-weight: bold;
            margin-bottom: 10px;
        }

        /* Estilo para el modal de registro */
  #modalRegistro .modal-content {
    background-color: #1f1f1f; /* Fondo oscuro */
    color: #fff; /* Texto blanco */
    border-radius: 10px;
    border: none;
  }

  #modalRegistro .modal-header {
    border-bottom: 1px solid #444; /* Línea separadora sutil */
  }

  #modalRegistro .modal-title {
    color: #fff;
  }

  #modalRegistro .btn-close {
    filter: invert(1); /* Cambia color del icono cerrar */
  }

  #modalRegistro .form-label {
    color: #ccc;
  }

  #modalRegistro .form-control {
    background-color: #333;
    color: #fff;
    border: 1px solid #555;
  }

  #modalRegistro .form-control:focus {
    background-color: #444;
    border-color: #777;
    box-shadow: none;
  }

  #modalRegistro .btn-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
  }

  #modalRegistro .btn-primary:hover {
    background-color: #0b5ed7;
    border-color: #0a58ca;
  }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-logo mb-4">
            <img src="Images/Logo.png" alt="Logo Pollos Don Chuy">
        </div>

        <!-- Mostrar mensajes de error correctamente -->
        <?php if (!empty($_SESSION["error"])): ?>
            <div id="error-message">
                <p><?php echo $_SESSION["error"]; ?></p>
            </div>
            <?php unset($_SESSION["error"]); ?> <!-- Borra el mensaje después de mostrarlo -->
        <?php endif; ?>

        <form action="procesar_login.php" method="POST">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" class="form-control" name="usuario" placeholder="Correo" required>
            </div>

            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" class="form-control" name="contraseña" placeholder="Contraseña" required>
            </div>

            <button type="submit" class="btn btn-login w-100">Entrar</button>
        </form>
        
        <p class="mt-3 text-center">
            ¿No tienes cuenta? <a href="#" data-bs-toggle="modal" data-bs-target="#modalRegistro">Crear cuenta</a>
        </p>
    </div>



      <!-- VENTANA MODAL DE REGISTRO -->
      <div class="modal fade" id="modalRegistro" tabindex="-1" aria-labelledby="modalRegistroLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content bg-dark text-white">
            <div class="modal-header">
              <h5 class="modal-title" id="modalRegistroLabel">Crear Cuenta</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
              <form action="registro.php" method="POST">
                <div class="mb-3">
                  <label for="nombre" class="form-label">Nombre</label>
                  <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>
                <div class="mb-3">
                  <label for="correo" class="form-label">Correo Electrónico</label>
                  <input type="email" class="form-control" id="correo" name="correo" required>
                </div>
                <div class="mb-3">
                  <label for="contraseña" class="form-label">Contraseña</label>
                  <input type="password" class="form-control" id="contraseña" name="contraseña" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Registrar</button>
              </form>
            </div>
          </div>
        </div>
      </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
