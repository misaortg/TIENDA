<?php
// Conexión a la base de datos
include '../includes/db.php';

// Consulta para obtener los productos con sus campos básicos
$sql = "SELECT id_pro, Nombre_pro, descripcion FROM productos";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Actualizar Productos</title>
  <!-- Cargar Bootstrap para estilos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  <h2>🔧 Actualizar Productos</h2>

  <div class="row">
    <!-- Iterar sobre cada producto y mostrarlo en una tarjeta -->
    <?php while ($row = $resultado->fetch_assoc()): ?>
      <div class="col-md-4 mb-3">
        <div class="card h-100">
          <div class="card-body">
            <!-- Mostrar nombre del producto -->
            <h5 class="card-title"><?= htmlspecialchars($row['Nombre_pro']) ?></h5>
            <!-- Mostrar descripción del producto -->
            <p class="card-text"><?= htmlspecialchars($row['descripcion']) ?></p>
            <!-- Botón para modificar el producto, pasando su ID por la URL -->
            <a href="actualizar_pro.php?id=<?= $row['id_pro'] ?>" class="btn btn-warning">Modificar</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- Botón para volver al panel principal -->
  <a href="panel.php" class="btn btn-secondary mt-3">Volver al Panel</a>
</body>
</html>
