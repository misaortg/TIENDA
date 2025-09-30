<?php
// Conexión a la base de datos
include("../includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Pagos Realizados</title>
  <!-- Bootstrap y Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .card-pago {
      box-shadow: 0 0 12px rgba(0,0,0,0.1);
      margin-bottom: 2rem;
    }
  </style>
</head>
<body class="p-4">
  <div class="container">
    <h2 class="mb-4 text-primary"><i class="bi bi-receipt"></i> Pagos Realizados por Clientes</h2>

    <?php
    // Obtener todos los pagos ordenados por fecha descendente
    $sql = "SELECT * FROM datos_pago ORDER BY fecha_pago DESC";
    $resultado = $conn->query($sql);

    // Iterar sobre cada pago
    while ($pago = $resultado->fetch_assoc()):
    ?>
      <div class="card card-pago">
        <div class="card-header bg-success text-white">
          <!-- Mostrar nombre del titular y cédula -->
          <strong><?= htmlspecialchars($pago['nombre_tarjeta']) ?></strong> 
          | <small>Cédula: <?= htmlspecialchars($pago['cedula']) ?></small>
        </div>
        <div class="card-body">
          <!-- Mostrar detalles del pago -->
          <p><i class="bi bi-calendar-check"></i> <strong>Fecha del pago:</strong> <?= $pago['fecha_pago'] ?></p>
          <p><i class="bi bi-geo-alt"></i> <strong>Dirección:</strong> <?= htmlspecialchars($pago['direccion']) ?></p>
          <p><i class="bi bi-telephone"></i> <strong>Teléfono:</strong> <?= htmlspecialchars($pago['telefono']) ?></p>

          <!-- Mostrar productos comprados -->
          <h6 class="mt-4 mb-2"><i class="bi bi-box-seam"></i> Productos Comprados:</h6>
          <ul class="list-group">
            <?php
            // Consulta para obtener los productos relacionados con el pago
            $detalle_sql = "SELECT dp.*, p.Nombre_pro FROM detalle_pago dp 
                            JOIN productos p ON dp.producto_id = p.id_pro
                            WHERE dp.pago_id = ?";
            $stmt = $conn->prepare($detalle_sql);
            $stmt->bind_param("i", $pago['id']);
            $stmt->execute();
            $detalles = $stmt->get_result();

            // Mostrar cada producto comprado
            if ($detalles->num_rows > 0):
              while ($producto = $detalles->fetch_assoc()):
            ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <?= htmlspecialchars($producto['Nombre_pro']) ?>
                  <span class="badge bg-primary rounded-pill">
                    Cantidad: <?= $producto['cantidad'] ?> | $<?= number_format($producto['precio'], 2) ?>
                  </span>
                </li>
            <?php
              endwhile;
            else:
              // Si no hay productos relacionados
              echo "<li class='list-group-item text-muted'>No se encontraron productos.</li>";
            endif;
            ?>
          </ul>
        </div>
      </div>
    <?php endwhile; ?>

    <!-- Botón para volver al panel principal -->
    <a href="panel.php" class="btn btn-secondary">Volver al panel</a>
  </div>
</body>
</html>