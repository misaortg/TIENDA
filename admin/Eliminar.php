<?php
// eliminar.php
include '../includes/db.php';

$sql = "SELECT id_pro, Nombre_pro, descripcion, precio, categoria FROM productos";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Eliminar Productos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

  <h2>Lista de Productos</h2>

  <table class="table table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Precio</th>
        <th>Categoría</th>
        
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $resultado->fetch_assoc()): ?>
        <tr>
          <td><?= $row["id_pro"] ?></td>
          <td><?= $row["Nombre_pro"] ?></td>
          <td><?= $row["descripcion"] ?></td>
          <td>$<?= number_format($row["precio"], 2) ?></td>
          <td><?= $row["categoria"] ?></td>
          <td>
            <form action="eliminar_producto.php" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este producto?');">
              <input type="hidden" name="id" value="<?= $row["id_pro"] ?>">
              <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <?php if (isset($_GET["mensaje"]) && $_GET["mensaje"] === "eliminado"): ?>
  <div class="alert alert-success">✅ Producto eliminado correctamente.</div>
<?php endif; ?>


  <a href="panel.php" class="btn btn-secondary">Volver</a>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
