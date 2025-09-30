<?php
// agregar_producto.php
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Producto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

  <h2>Agregar Nuevo Producto</h2>

<form action="guardar_producto.php" method="POST">
  <div class="mb-3">
    <label class="form-label">Nombre del producto</label>
    <input type="text" class="form-control" name="nombre" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Descripción</label>
    <textarea class="form-control" name="descripcion" required></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Precio</label>
    <input type="number" class="form-control" name="precio" step="0.01" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Categoría</label>
    <input type="text" class="form-control" name="categoria" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Nombre del archivo de imagen (ej. iphone13.png)</label>
    <input type="text" class="form-control" name="imagen" placeholder="Ejemplo: samsung.jpg" required>
  </div>
  <button type="submit" class="btn btn-success">Guardar Producto</button>
  <a href="panel.php" class="btn btn-secondary">Cancelar</a>
</form>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

