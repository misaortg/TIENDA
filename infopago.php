<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Pago Seguro - MK TECH</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #0d6efd, #1e3c72);
      height: 100vh; margin: 0;
      display: flex; align-items: center; justify-content: center;
    }
    .payment-box {
      background: #fff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 0 25px rgba(0,0,0,0.3);
      max-width: 420px; width: 100%;
    }
    .form-control, .btn { border-radius: 10px; }
    .text-divider {
      text-align: center; color: #777; margin: 20px 0;
    }
    .text-divider::before, .text-divider::after {
      content: ""; display: inline-block; width: 40%; height: 1px; background: #ccc;
      vertical-align: middle; margin: 0 5px;
    }
  </style>
</head>
  <body>
  <div class="payment-box text-center p-4">
    <i class="bi bi-credit-card-fill text-primary fs-2 mb-3"></i>
    <h2 class="text-primary fw-bold mb-4">Proceso de Pago</h2>
    <form method="POST" action="finalizar_pago.php">
      <!-- Datos de la tarjeta -->
      <input type="text" name="nombre_tarjeta" class="form-control mb-3" placeholder="Nombre en la tarjeta" required>
      <input type="text" name="numero_tarjeta" class="form-control mb-3" maxlength="16" placeholder="Número de tarjeta" required>
      <div class="row">
        <div class="col"><input type="text" name="fecha_exp" class="form-control mb-3" placeholder="MM/AA" required></div>
        <div class="col"><input type="text" name="cvv" class="form-control mb-3" maxlength="3" placeholder="CVV" required></div>
      </div>

      <hr>

      <!-- Datos personales -->
      <input type="text" name="cedula" class="form-control mb-3" placeholder="Cédula" required>
      <input type="text" name="direccion" class="form-control mb-3" placeholder="Dirección" required>
      <input type="text" name="telefono" class="form-control mb-3" placeholder="Número de teléfono" required>

      <button type="submit" class="btn btn-success w-100 mb-3">
        <i class="bi bi-credit-card-2-front-fill me-1"></i> Pagar con Tarjeta
      </button>
    </form>

    <div class="text-divider">o pagar con</div>
    <a href="https://www.paypal.com/signin" target="_blank" class="btn btn-primary w-100 mb-3">
      <i class="bi bi-paypal me-1"></i> PayPal
    </a>
    <a href="index.php" class="btn btn-outline-secondary w-100">
      <i class="bi bi-arrow-left-circle me-1"></i> Volver al Inicio
    </a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

