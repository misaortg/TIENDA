<?php
session_start();

// Verificar si el usuario está autenticado como administrador
if (!isset($_SESSION['admin'])) {
    // Si no está logueado, redirigir al login
    header("Location: login.php");
    exit();
}

// Obtener el nombre de usuario del administrador
$admin = $_SESSION['admin'];

// Conexión a la base de datos
include '../includes/db.php';

// Consulta para obtener todos los productos
$sql = "SELECT id_pro, Nombre_pro, descripcion, precio, categoria FROM productos";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Productos disponibles</title>
  <!-- Bootstrap y Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #f7f9fc;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.08);
    }
    .card-title {
      font-size: 1.2rem;
      font-weight: bold;
    }
    .price-tag {
      color: #0d6efd;
      font-weight: bold;
    }
  </style>
</head>
<body class="container py-5">

  <!-- Título principal -->
  <h2 class="mb-4">📦 Lista de Productos</h2>

  <div class="row">
    <!-- Iterar sobre cada producto y mostrarlo en una tarjeta -->
    <?php while ($row = $resultado->fetch_assoc()): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100">
          <div class="card-body">
            <!-- Nombre del producto -->
            <h5 class="card-title"><?= htmlspecialchars($row['Nombre_pro']) ?></h5>
            <!-- Descripción del producto -->
            <p class="card-text"><?= htmlspecialchars($row['descripcion']) ?></p>
            <!-- Precio del producto -->
            <p class="price-tag">💰 $<?= number_format($row['precio'], 2) ?></p>
            <!-- Categoría del producto -->
            <p class="text-muted">Categoría: <?= htmlspecialchars($row['categoria']) ?></p>
            <!-- ID del producto -->
            <span class="badge bg-secondary">ID #<?= $row['id_pro'] ?></span>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- Botón para volver al panel principal -->
  <a href="panel.php" class="btn btn-outline-primary mt-4">← Volver al Panel</a>

</body>
</html>