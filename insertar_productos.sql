-- Script para insertar productos de ejemplo en la base de datos

USE tienda;

-- Insertar productos de ejemplo
INSERT INTO productos (Nombre_pro, descripcion, precio, categoria, imagen) VALUES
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

