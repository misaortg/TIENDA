<?php
session_start();
include("includes/db.php");

// Paso 2: Recoger datos del formulario
$nombre     = $_POST['nombre_tarjeta'] ?? '';
$numero     = $_POST['numero_tarjeta'] ?? '';
$fecha      = $_POST['fecha_exp'] ?? '';
$cvv        = $_POST['cvv'] ?? '';
$cedula     = $_POST['cedula'] ?? '';
$direccion  = $_POST['direccion'] ?? '';
$telefono   = $_POST['telefono'] ?? '';

// Validación rápida
if (!$nombre || !$numero || !$fecha || !$cvv || !$cedula || !$direccion || !$telefono) {
  echo "<div style='text-align:center;color:red;padding:2rem;'>Todos los campos son obligatorios. <br><a href='infopago.php'>Volver</a></div>";
  exit();
}

// Inserta en la base de datos
$sql = "INSERT INTO datos_pago (nombre_tarjeta, numero_tarjeta, fecha_expiracion, cvv, cedula, direccion, telefono)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $nombre, $numero, $fecha, $cvv, $cedula, $direccion, $telefono);
$stmt->execute();

$pago_id = $stmt->insert_id; // ID del pago recién creado

foreach ($_SESSION['carrito'] as $producto) {
  $producto_id = $producto['id'];
  $cantidad    = $producto['cantidad'];
  $precio      = $producto['precio'];
  
  $sql_detalle = "INSERT INTO detalle_pago (pago_id, producto_id, cantidad, precio)
                  VALUES (?, ?, ?, ?)";
  $stmt_detalle = $conn->prepare($sql_detalle);
  $stmt_detalle->bind_param("iiid", $pago_id, $producto_id, $cantidad, $precio);
  $stmt_detalle->execute();
}

?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Compra Exitosa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #787fe2ff, #cfd1ebff);
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
    }
  </style>
</head>
<body>



  <!-- Toast flotante personalizado -->
  <div class="toast align-items-center text-bg-success border-0 show" role="alert"
       aria-live="assertive" aria-atomic="true"
       style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
    <div class="d-flex">
      <div class="toast-body">
        <i class="bi bi-check-circle-fill me-2"></i> ¡Compra realizada con éxito!
        <br><strong>Haz clic en "Aceptar" para continuar.</strong>
      </div>
      <button id="aceptarBtn" class="btn btn-light btn-sm m-2">Aceptar</button>
    </div>
  </div>

  <script>
    document.getElementById('aceptarBtn').addEventListener('click', function () {
      // Vacía el carrito llamando al mismo script
      fetch('vaciar_carrito.php')
        .then(() => {
          window.location.href = 'carrito.php'; // Redirige al carrito
        });
    });
  </script>
  <!-- Agradecimiento visual -->
<div style="text-align: center; margin-top: 2rem;">
  <h1 style="
    font-size: 2.8rem;
    font-weight: bold;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #ffffff;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.4);">
    🎉 Gracias por su compra
  </h1>
  <img src="img/mktech.jpg" alt="Gracias por su compra" style="
    max-width: 80%;
    height: auto;
    margin-top: 1rem;
    border-radius: 12px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.4);" />
</div>


</body>
</html>


