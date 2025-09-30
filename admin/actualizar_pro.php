<?php
// Conexión a la base de datos
include '../includes/db.php';

// Obtener el ID del producto desde la URL, asegurando que sea un entero
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Validar que el ID sea válido
if ($id === 0) {
  die("❌ ID inválido.");
}

// Consultar los datos actuales del producto
$sql = "SELECT * FROM productos WHERE id_pro = $id";
$resultado = $conn->query($sql);
$producto = $resultado->fetch_assoc();

// Verificar si se envió el formulario (método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Obtener los datos del formulario
  $nombre = $_POST['nombre'];
  $descripcion = $_POST['descripcion'];
  $precio = floatval($_POST['precio']); // Convertir a número decimal
  $categoria = $_POST['categoria'];

  // Preparar la consulta para actualizar el producto
  $updateSql = "UPDATE productos SET 
    Nombre_pro = ?, 
    descripcion = ?, 
    precio = ?, 
    categoria = ? 
    WHERE id_pro = ?";

  // Ejecutar la consulta con parámetros seguros
  $stmt = $conn->prepare($updateSql);
  $stmt->bind_param("ssdsi", $nombre, $descripcion, $precio, $categoria, $id);
  $stmt->execute();

  // Redirigir al panel con mensaje de éxito
  header("Location: panel.php?mensaje=modificado");
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Producto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  <h2>✏️ Editar Producto</h2>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Nombre</label>
      <input type="text" name="nombre" value="<?= htmlspecialchars($producto['Nombre_pro']) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Descripción</label>
      <textarea name="descripcion" class="form-control" required><?= htmlspecialchars($producto['descripcion']) ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Precio</label>
      <input type="number" name="precio" step="0.01" value="<?= $producto['precio'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Categoría</label>
      <input type="text" name="categoria" value="<?= htmlspecialchars($producto['categoria']) ?>" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Guardar cambios</button>
    <a href="actualizar.php" class="btn btn-secondary">Cancelar</a>
  </form>
</body>
</html>
