<?php
// Conexión a la base de datos
$conn = new mysqli("localhost", "root", "", "tienda");

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Recibir los datos del formulario
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];
$categoria = $_POST['categoria'];
$imagen = $_POST['imagen']; // Solo el nombre, como 'iphone.jpg'

// Insertar en la base de datos
$sql = "INSERT INTO productos (Nombre_pro, descripcion, precio, categoria, imagen)
        VALUES ('$nombre', '$descripcion', '$precio', '$categoria', '$imagen')";

if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('✅ Producto agregado satisfactoriamente');
            window.location.href = 'productos.php';
          </script>";
} else {
    echo "<script>
            alert('❌ Error al agregar producto: " . $conn->error . "');
            window.history.back();
          </script>";
}

$conn->close();
?>
