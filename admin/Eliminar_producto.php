<?php
// Conexión a la base de datos
include '../includes/db.php';

// Verificar que se haya enviado el formulario por método POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Obtener el ID del producto desde el formulario
  $id = $_POST["id"];

  // Preparar la consulta SQL para eliminar el producto
  $sql = "DELETE FROM productos WHERE id_pro = ?";
  $stmt = $conn->prepare($sql);

  if ($stmt) {
    // Asociar el parámetro ID como entero
    $stmt->bind_param("i", $id);

    // Ejecutar la consulta
    if ($stmt->execute()) {
      // Redirigir con mensaje de éxito si se eliminó correctamente
      header("Location: eliminar.php?mensaje=eliminado");
      exit;
    } else {
      // Mostrar mensaje de error si la ejecución falla
      echo "<div class='alert alert-danger mt-3'>❌ Error al eliminar el producto.</div>";
    }

    // Cerrar el statement
    $stmt->close();
  } else {
    // Mostrar mensaje de error si la preparación falla
    echo "<div class='alert alert-danger mt-3'>❌ Error al preparar la eliminación.</div>";
  }

  // Cerrar la conexión a la base de datos
  $conn->close();
}
?>