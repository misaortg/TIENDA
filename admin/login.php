<?php
session_start();
$error = isset($_SESSION['error']) ? $_SESSION['error'] : "";
unset($_SESSION['error']); // Limpiar el error después de mostrarlo
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Administrador</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(135deg, #667eea, #9296d8ff);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .login-card {
      background: white;
      padding: 2.5rem;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      width: 100%;
      max-width: 420px;
      transition: transform 0.3s ease;
    }
    .login-card:hover {
      transform: translateY(-5px);
    }
    .login-title {
      font-weight: 700;
      margin-bottom: 1.8rem;
      color: #4b3f72;
      text-align: center;
      letter-spacing: 1.2px;
    }
    .btn-primary {
      background-color: #6c63ff;
      border: none;
      font-weight: 600;
      padding: 0.6rem 0;
      font-size: 1.1rem;
      border-radius: 8px;
      transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #574b90;
    }
    .btn-secondary {
      background-color: #f0f0f0;
      color: #333;
      border: none;
      font-weight: 600;
      padding: 0.6rem 0;
      font-size: 1.1rem;
      border-radius: 8px;
      margin-top: 10px;
      width: 100%;
      transition: background-color 0.3s ease;
    }
    .btn-secondary:hover {
      background-color: #dcdcdc;
    }
    label {
      font-weight: 600;
      color: #4b3f72;
    }

    /* Modal styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background-color: rgba(0,0,0,0.5);
    }
    .modal-content {
      background-color: #fff;
      margin: 15% auto;
      padding: 20px;
      width: 300px;
      border-radius: 8px;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .close {
      color: #aaa;
      float: right;
      font-size: 20px;
      font-weight: bold;
      cursor: pointer;
    }
    .close:hover {
      color: #000;
    }
  </style>
</head>
<body>
  <div class="login-card shadow">
    <h2 class="login-title">Acceso Administrador</h2>
    <form action="procesar.php" method="post" autocomplete="off">
      <div class="mb-4">
        <label for="usuario" class="form-label">Usuario</label>
        <input type="text" id="usuario" name="usuario" class="form-control" required autofocus placeholder="Ingrese su usuario" />
      </div>
      <div class="mb-4">
        <label for="clave" class="form-label">Contraseña</label>
        <input type="password" id="clave" name="clave" class="form-control" required placeholder="Ingrese su contraseña" />
      </div>
      <button type="submit" class="btn btn-primary w-100">Ingresar</button>
    </form>
    <button onclick="window.location.href='../index.php'" class="btn btn-secondary mt-3">← Volver al Inicio</button>
  </div>

  <!-- Modal de error -->
  <div id="errorModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="cerrarModal()">&times;</span>
      <p><?= htmlspecialchars($error) ?></p>
    </div>
  </div>

  <script>
    // Mostrar el modal si hay error
    <?php if (!empty($error)): ?>
      document.getElementById("errorModal").style.display = "block";
    <?php endif; ?>

    function cerrarModal() {
      document.getElementById("errorModal").style.display = "none";
    }
  </script>
</body>
</html>