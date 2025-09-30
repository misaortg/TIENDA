<?php
// Script para configurar automáticamente la base de datos
// Ejecuta este archivo desde el navegador: http://localhost/TiendaMK/setup_database.php

echo "<h1>Configuración de Base de Datos - MK Tech</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .info { color: blue; }
    pre { background: #f4f4f4; padding: 10px; border-radius: 5px; }
</style>";

try {
    // Conectar a MySQL sin especificar base de datos
    $conn = new mysqli('localhost', 'root', '');
    
    if ($conn->connect_error) {
        throw new Exception("Error de conexión: " . $conn->connect_error);
    }
    
    echo "<p class='info'>✅ Conectado a MySQL exitosamente</p>";
    
    // Crear base de datos
    $sql = "CREATE DATABASE IF NOT EXISTS `tienda` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
    if ($conn->query($sql) === TRUE) {
        echo "<p class='success'>✅ Base de datos 'tienda' creada/verificada exitosamente</p>";
    } else {
        throw new Exception("Error creando base de datos: " . $conn->error);
    }
    
    // Seleccionar la base de datos
    $conn->select_db('tienda');
    echo "<p class='info'>✅ Base de datos 'tienda' seleccionada</p>";
    
    // Crear tabla productos
    $sql = "CREATE TABLE IF NOT EXISTS `productos` (
        `ID_pro` int NOT NULL AUTO_INCREMENT,
        `Nombre_pro` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
        `descripcion` text COLLATE utf8mb4_general_ci NOT NULL,
        `precio` double NOT NULL,
        `categoria` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
        `imagen` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
        PRIMARY KEY (`ID_pro`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p class='success'>✅ Tabla 'productos' creada/verificada exitosamente</p>";
    } else {
        throw new Exception("Error creando tabla productos: " . $conn->error);
    }
    
    // Crear tabla usuarios
    $sql = "CREATE TABLE IF NOT EXISTS `usuarios` (
        `ID_usuario` int NOT NULL AUTO_INCREMENT,
        `usuario` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
        `clave` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
        PRIMARY KEY (`ID_usuario`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p class='success'>✅ Tabla 'usuarios' creada/verificada exitosamente</p>";
    } else {
        throw new Exception("Error creando tabla usuarios: " . $conn->error);
    }
    
    // Insertar usuario administrador
    $sql = "INSERT INTO `usuarios` (`usuario`, `clave`) VALUES ('Admin', '1234') 
            ON DUPLICATE KEY UPDATE `clave` = VALUES(`clave`)";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p class='success'>✅ Usuario administrador configurado</p>";
    } else {
        echo "<p class='error'>⚠️ Error con usuario administrador: " . $conn->error . "</p>";
    }
    
    // Verificar si ya hay productos
    $result = $conn->query("SELECT COUNT(*) as count FROM productos");
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        // Insertar productos de ejemplo
        $productos = [
            ['iPhone 16 Pro Max', 'Pantalla 120Hz, 256GB, Cámara 64MP, Pantalla 6.9, 5G', 61995.00, 'celulares', 'iphone16promax.jpg'],
            ['iPhone 13 Pro Max', 'Pantalla Super Retina XDR, 256 GB, Cámara 48MP, Pantalla 6.7, 4.5 G', 49999.00, 'celulares', 'iphone13promax.jpg'],
            ['Laptop HP Core i5', 'Pantalla OLED 18 pLg, 1TB SSD, Puerto HDMI C, 4.6 Ghz', 42999.00, 'laptops', 'laptophpi5.png'],
            ['Samsung Galaxy S24', 'Pantalla 6.2", 128GB, Cámara 50MP, Android 14', 45999.00, 'celulares', 'samsung-s24.jpg'],
            ['MacBook Air M2', 'Pantalla 13.6", 256GB SSD, Chip M2, macOS', 89999.00, 'laptops', 'macbook-air.jpg'],
            ['TV Samsung 55" 4K', 'Smart TV 55", 4K Ultra HD, HDR, WiFi', 35999.00, 'televisores', 'tv-samsung-55.jpg'],
            ['AirPods Pro', 'Auriculares inalámbricos, Cancelación de ruido activa', 8999.00, 'accesorios', 'airpods-pro.jpg'],
            ['iPad Air 5ta Gen', 'Pantalla 10.9", 256GB, Chip M1, WiFi + Cellular', 32999.00, 'tablets', 'ipad-air.jpg'],
            ['Dell XPS 13', 'Pantalla 13.4", 512GB SSD, Intel Core i7, Windows 11', 65999.00, 'laptops', 'dell-xps13.jpg'],
            ['Sony WH-1000XM5', 'Auriculares over-ear, Cancelación de ruido líder', 12999.00, 'accesorios', 'sony-wh1000xm5.jpg'],
            ['LG OLED 65"', 'TV OLED 65", 4K, HDR, Smart TV', 89999.00, 'televisores', 'lg-oled-65.jpg'],
            ['Apple Watch Series 9', 'Reloj inteligente, GPS, Monitoreo cardíaco', 15999.00, 'accesorios', 'apple-watch-9.jpg']
        ];
        
        $stmt = $conn->prepare("INSERT INTO productos (Nombre_pro, descripcion, precio, categoria, imagen) VALUES (?, ?, ?, ?, ?)");
        
        foreach ($productos as $producto) {
            $stmt->bind_param("ssdss", $producto[0], $producto[1], $producto[2], $producto[3], $producto[4]);
            $stmt->execute();
        }
        
        echo "<p class='success'>✅ " . count($productos) . " productos de ejemplo insertados</p>";
        $stmt->close();
    } else {
        echo "<p class='info'>ℹ️ Ya existen productos en la base de datos</p>";
    }
    
    // Mostrar estadísticas
    $result = $conn->query("SELECT COUNT(*) as count FROM productos");
    $productos_count = $result->fetch_assoc()['count'];
    
    $result = $conn->query("SELECT COUNT(*) as count FROM usuarios");
    $usuarios_count = $result->fetch_assoc()['count'];
    
    echo "<h2>📊 Estadísticas de la Base de Datos</h2>";
    echo "<p><strong>Productos:</strong> $productos_count</p>";
    echo "<p><strong>Usuarios:</strong> $usuarios_count</p>";
    
    echo "<h2>🎉 ¡Configuración Completada!</h2>";
    echo "<p class='success'>La base de datos está lista para usar.</p>";
    echo "<p><a href='admin/productos.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Ver Página de Productos</a></p>";
    echo "<p><a href='index.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Ir al Inicio</a></p>";
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<h3>Posibles soluciones:</h3>";
    echo "<ul>";
    echo "<li>Verifica que MySQL esté ejecutándose</li>";
    echo "<li>Verifica que el usuario 'root' tenga permisos</li>";
    echo "<li>Verifica que no haya contraseña en MySQL (configuración por defecto de XAMPP/Laragon)</li>";
    echo "<li>Si usas contraseña, modifica el archivo includes/db.php</li>";
    echo "</ul>";
}

// Cerrar conexión
if (isset($conn)) {
    $conn->close();
}
?> 