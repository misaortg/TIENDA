-- Script completo para configurar la base de datos de MK Tech
-- Ejecuta este script en MySQL para crear la base de datos y todas las tablas

-- Crear la base de datos si no existe
CREATE DATABASE IF NOT EXISTS `tienda` 
DEFAULT CHARACTER SET utf8mb4 
COLLATE utf8mb4_general_ci;

-- Usar la base de datos
USE `tienda`;

-- Crear tabla de productos
CREATE TABLE IF NOT EXISTS `productos` (
  `ID_pro` int NOT NULL AUTO_INCREMENT,
  `Nombre_pro` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_general_ci NOT NULL,
  `precio` double NOT NULL,
  `categoria` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `imagen` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`ID_pro`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Crear tabla de usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `ID_usuario` int NOT NULL AUTO_INCREMENT,
  `usuario` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `clave` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`ID_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insertar usuario administrador por defecto
INSERT INTO `usuarios` (`usuario`, `clave`) VALUES
('Admin', '1234')
ON DUPLICATE KEY UPDATE `clave` = VALUES(`clave`);

-- Insertar productos de ejemplo
INSERT INTO `productos` (`Nombre_pro`, `descripcion`, `precio`, `categoria`, `imagen`) VALUES
('iPhone 16 Pro Max', 'Pantalla 120Hz, 256GB, Cámara 64MP, Pantalla 6.9, 5G', 61995.00, 'celulares', 'iphone16promax.jpg'),
('iPhone 13 Pro Max', 'Pantalla Super Retina XDR, 256 GB, Cámara 48MP, Pantalla 6.7, 4.5 G', 49999.00, 'celulares', 'iphone13promax.jpg'),
('Laptop HP Core i5', 'Pantalla OLED 18 pLg, 1TB SSD, Puerto HDMI C, 4.6 Ghz', 42999.00, 'laptops', 'laptophpi5.png'),
('Samsung Galaxy S24', 'Pantalla 6.2", 128GB, Cámara 50MP, Android 14', 45999.00, 'celulares', 'samsung-s24.jpg'),
('MacBook Air M2', 'Pantalla 13.6", 256GB SSD, Chip M2, macOS', 89999.00, 'laptops', 'macbook-air.jpg'),
('TV Samsung 55" 4K', 'Smart TV 55", 4K Ultra HD, HDR, WiFi', 35999.00, 'televisores', 'tv-samsung-55.jpg'),
('AirPods Pro', 'Auriculares inalámbricos, Cancelación de ruido activa', 8999.00, 'accesorios', 'airpods-pro.jpg'),
('iPad Air 5ta Gen', 'Pantalla 10.9", 256GB, Chip M1, WiFi + Cellular', 32999.00, 'tablets', 'ipad-air.jpg'),
('Dell XPS 13', 'Pantalla 13.4", 512GB SSD, Intel Core i7, Windows 11', 65999.00, 'laptops', 'dell-xps13.jpg'),
('Sony WH-1000XM5', 'Auriculares over-ear, Cancelación de ruido líder', 12999.00, 'accesorios', 'sony-wh1000xm5.jpg'),
('LG OLED 65"', 'TV OLED 65", 4K, HDR, Smart TV', 89999.00, 'televisores', 'lg-oled-65.jpg'),
('Apple Watch Series 9', 'Reloj inteligente, GPS, Monitoreo cardíaco', 15999.00, 'accesorios', 'apple-watch-9.jpg');

-- Verificar que todo se creó correctamente
SELECT 'Base de datos configurada exitosamente!' as mensaje;
SELECT COUNT(*) as total_productos FROM productos;
SELECT COUNT(*) as total_usuarios FROM usuarios; 