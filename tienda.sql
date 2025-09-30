-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 31, 2025 at 02:51 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tienda`
--

-- --------------------------------------------------------

--
-- Table structure for table `datos_pago`
--

CREATE TABLE `datos_pago` (
  `id` int NOT NULL,
  `nombre_tarjeta` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numero_tarjeta` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fecha_expiracion` varchar(7) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cvv` varchar(5) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cedula` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `direccion` text COLLATE utf8mb4_general_ci,
  `telefono` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fecha_pago` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `datos_pago`
--

INSERT INTO `datos_pago` (`id`, `nombre_tarjeta`, `numero_tarjeta`, `fecha_expiracion`, `cvv`, `cedula`, `direccion`, `telefono`, `fecha_pago`) VALUES
(1, 'Misael Ortega', '5009938395867930', '0906', '123', '40234567897', 'La Vega, María Auxiliadora Calle 2', '8095734942', '2025-07-31 13:23:37'),
(2, 'Kao', '6994590396', '2204', '234', '4027683924', 'Haiti', '8297593556', '2025-07-31 13:59:27'),
(3, 'antonio', '123456474', '0809', '876', '4027698437', 'Manoguayabo', '8097960718', '2025-07-31 14:25:03'),
(4, 'gfsfsdsgab', '425326', '1111', '109', '4653426322', 'DHGSREHRWHJ', '6573433635', '2025-07-31 14:35:05'),
(5, 'HBHJUVHJB', '8798798', '6677', '979', '897807079', 'HGIGKGHOH', '768698769867', '2025-07-31 14:39:01');

-- --------------------------------------------------------

--
-- Table structure for table `detalle_pago`
--

CREATE TABLE `detalle_pago` (
  `id` int NOT NULL,
  `pago_id` int NOT NULL,
  `producto_id` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detalle_pago`
--

INSERT INTO `detalle_pago` (`id`, `pago_id`, `producto_id`, `cantidad`, `precio`) VALUES
(1, 2, 2, 1, '49999.00'),
(2, 3, 7, 1, '8999.00'),
(3, 3, 24, 1, '15999.00'),
(4, 4, 2, 1, '49999.00'),
(5, 5, 19, 1, '8999.00'),
(6, 5, 14, 1, '49999.00');

-- --------------------------------------------------------

--
-- Table structure for table `productos`
--

CREATE TABLE `productos` (
  `ID_pro` int NOT NULL,
  `Nombre_pro` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_general_ci NOT NULL,
  `precio` double NOT NULL,
  `categoria` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `imagen` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `productos`
--

INSERT INTO `productos` (`ID_pro`, `Nombre_pro`, `descripcion`, `precio`, `categoria`, `imagen`) VALUES
(1, 'iPhone 16 Pro Max', 'Pantalla 120Hz, 256GB, Cámara 64MP, Pantalla 6.9, 5G', 61995, 'celulares', 'iphone16promax.jpg'),
(2, 'iPhone 13 Pro Max', 'Pantalla Super Retina XDR, 256 GB, Cámara 48MP, Pantalla 6.7, 4.5 G', 50000, 'celulares', 'iphone13promax.jpg'),
(3, 'Laptop HP Core i5', 'Pantalla OLED 18 pLg, 1TB SSD, Puerto HDMI C, 4.6 Ghz', 80000, 'laptops', 'laptophpi5.png'),
(4, 'Samsung Galaxy S24', 'Pantalla 6.2\", 128GB, Cámara 50MP, Android 14', 45999, 'celulares', 'samsung-s24.jpg'),
(5, 'MacBook Air M2', 'Pantalla 13.6\", 256GB SSD, Chip M2, macOS', 89999, 'laptops', 'macbook-air.jpg'),
(6, 'TV Samsung 55\" 4K', 'Smart TV 55\", 4K Ultra HD, HDR, WiFi', 35999, 'televisores', 'tv-samsung-55.jpg'),
(7, 'AirPods Pro', 'Auriculares inalámbricos, Cancelación de ruido activa', 8999, 'accesorios', 'airpods-pro.jpg'),
(8, 'iPad Air 5ta Gen', 'Pantalla 10.9\", 256GB, Chip M1, WiFi + Cellular', 32999, 'tablets', 'ipad-air.jpg'),
(9, 'Dell XPS 13', 'Pantalla 13.4\", 512GB SSD, Intel Core i7, Windows 11', 65999, 'laptops', 'dell-xps13.jpg'),
(10, 'Sony WH-1000XM5', 'Auriculares over-ear, Cancelación de ruido líder', 12999, 'accesorios', 'sony-wh1000xm5.jpg'),
(11, 'LG OLED 65\"', 'TV OLED 65\", 4K, HDR, Smart TV', 89999, 'televisores', 'lg-oled-65.jpg'),
(13, 'iPhone 16 Pro Max', 'Pantalla 120Hz, 256GB, Cámara 64MP, Pantalla 6.9, 5G', 61995, 'celulares', 'iphone16promax.jpg'),
(14, 'iPhone 13 Pro Max', 'Pantalla Super Retina XDR, 256 GB, Cámara 48MP, Pantalla 6.7, 4.5 G', 49999, 'celulares', 'iphone13promax.jpg'),
(15, 'Laptop HP Core i5', 'Pantalla OLED 18 pLg, 1TB SSD, Puerto HDMI C, 4.6 Ghz', 42999, 'laptops', 'laptophpi5.png'),
(16, 'Samsung Galaxy S24', 'Pantalla 6.2\", 128GB, Cámara 50MP, Android 14', 45999, 'celulares', 'samsung-s24.jpg'),
(17, 'MacBook Air M2', 'Pantalla 13.6\", 256GB SSD, Chip M2, macOS', 89999, 'laptops', 'macbook-air.jpg'),
(18, 'TV Samsung 55\" 4K', 'Smart TV 55\", 4K Ultra HD, HDR, WiFi', 35999, 'televisores', 'tv-samsung-55.jpg'),
(19, 'AirPods Pro', 'Auriculares inalámbricos, Cancelación de ruido activa', 8999, 'accesorios', 'airpods-pro.jpg'),
(20, 'iPad Air 5ta Gen', 'Pantalla 10.9\", 256GB, Chip M1, WiFi + Cellular', 32999, 'tablets', 'ipad-air.jpg'),
(21, 'Dell XPS 13', 'Pantalla 13.4\", 512GB SSD, Intel Core i7, Windows 11', 65999, 'laptops', 'dell-xps13.jpg'),
(22, 'Sony WH-1000XM5', 'Auriculares over-ear, Cancelación de ruido líder', 12999, 'accesorios', 'sony-wh1000xm5.jpg'),
(23, 'LG OLED 65\"', 'TV OLED 65\", 4K, HDR, Smart TV', 89999, 'televisores', 'lg-oled-65.jpg'),
(24, 'Apple Watch Series 9', 'Reloj inteligente, GPS, Monitoreo cardíaco', 15999, 'accesorios', 'apple-watch-9.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `ID_usuario` int NOT NULL,
  `usuario` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `clave` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`ID_usuario`, `usuario`, `clave`) VALUES
(1, 'Admin', '1234'),
(3, 'Admin', '1234');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `datos_pago`
--
ALTER TABLE `datos_pago`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detalle_pago`
--
ALTER TABLE `detalle_pago`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pago_id` (`pago_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indexes for table `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`ID_pro`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`ID_usuario`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `datos_pago`
--
ALTER TABLE `datos_pago`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `detalle_pago`
--
ALTER TABLE `detalle_pago`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `productos`
--
ALTER TABLE `productos`
  MODIFY `ID_pro` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `ID_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detalle_pago`
--
ALTER TABLE `detalle_pago`
  ADD CONSTRAINT `detalle_pago_ibfk_1` FOREIGN KEY (`pago_id`) REFERENCES `datos_pago` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_pago_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`ID_pro`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
