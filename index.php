<?php
require_once 'includes/carrito.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MK TECH</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS CDN -->
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">MK Tech</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="#">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/productos.php">Productos</a></li>
        <li class="nav-item">
          <a class="nav-link" href="carrito.php" style="position: relative;">
            <i class="bi bi-cart3"></i> Carrito
            <?php if (!carritoVacio()): ?>
              <span class="badge bg-danger" style="position: absolute; top: -8px; right: -8px; font-size: 0.7rem;">
                <?php echo obtenerCantidadTotal(); ?>
              </span>
            <?php endif; ?>
          </a>
        </li>
        <li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
      </ul>

      <!-- Ícono de usuario -->
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="admin/login.php" title="Administrador">
            <i class="bi bi-person-circle" style="font-size: 1.5rem;"></i>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- CABECERA -->
<div class="bg-primary text-white text-center py-5">
  <h1>MK TECH, Tecnologia en tus manos</h1>
  <p>Celulares, TVs, computadoras y más</p>
</div>

<!-- SECCIÓN SOBRE MK TECH -->
<div class="container my-5">
  <div class="row align-items-center">
    <!-- Imagen destacada -->
    <div class="col-md-6">
      <img src="img/mktech.jpg" class="img-fluid rounded shadow-lg" alt="MK Tech - Tecnología a tu alcance">
    </div>

    <!-- Descripción llamativa -->
    <div class="col-md-6">
      <h2 class="fw-bold text-primary">Bienvenido a MK TECH</h2>
      <p class="text-muted">Tu destino para los últimos avances en tecnología. En MK Tech, ofrecemos celulares, laptops, televisores y más, siempre con calidad garantizada y a los mejores precios.</p>
      <ul class="list-unstyled">
        <li><i class="bi bi-phone-fill text-success"></i> Smartphones de última generación.</li>
        <li><i class="bi bi-laptop text-danger"></i> Laptops potentes para trabajo y gaming.</li>
        <li><i class="bi bi-tv text-warning"></i> Televisores Smart con calidad 4K y OLED.</li>
        <li><i class="bi bi-headset text-info"></i> Accesorios tecnológicos para complementar tu equipo.</li>
      </ul>
      <a href="admin/productos.php" class="btn btn-outline-primary mt-3">Explorar productos</a>
    </div>
  </div>
</div>

<div class="container my-5">
  <h2 class="mb-4 text-center">Productos Destacados</h2>
  <div class="row">
    <!-- iPhone 16 PRO MAX -->
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow">
        <img src="img/iphone16pro.jpg" class="card-img-top img-fluid" alt="iPhone 16 Pro Max" style="width: 90%; height: 300px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title">iPhone 16 Pro Max</h5>
          <p class="card-text">Pantalla 120Hz, 256GB, Cámara 64MP, Pantalla 6.9, 5G"</p>
          <p class="text-success fw-bold">$61,995</p>
          <form method="POST" action="carrito.php" style="display: inline;">
            <input type="hidden" name="accion" value="agregar">
            <input type="hidden" name="id" value="1">
            <input type="hidden" name="nombre" value="iPhone 16 Pro Max">
            <input type="hidden" name="precio" value="61995.00">
            <input type="hidden" name="imagen" value="iphone16pro.jpg">
            <input type="hidden" name="redirect" value="index.php">
            <button type="submit" class="btn btn-primary w-100">
              <i class="bi bi-cart-plus"></i> Agregar al carrito
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- Laptop Hp Core i5 -->
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow">
        <img src="img/laptophpi5.PNG" class="card-img-top img-fluid" alt="Laptop Hp Core i5" style="width: 150%; height: 300px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title">Laptop Hp Core I5</h5>
          <p class="card-text">Pantalla OLED 18 pLg, 1TB SSD, Puerto HDMI C, 4.6 Ghz"</p>
          <p class="text-success fw-bold">$42,999</p>
          <form method="POST" action="carrito.php" style="display: inline;">
            <input type="hidden" name="accion" value="agregar">
            <input type="hidden" name="id" value="3">
            <input type="hidden" name="nombre" value="Laptop HP Core i5">
            <input type="hidden" name="precio" value="42999.00">
            <input type="hidden" name="imagen" value="laptophpi5.png">
            <input type="hidden" name="redirect" value="index.php">
            <button type="submit" class="btn btn-primary w-100">
              <i class="bi bi-cart-plus"></i> Agregar al carrito
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- iPhone 13 pro max -->
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow">
        <img src="img/iphone13promax.jpg" class="card-img-top img-fluid" alt="iPhone 13 Pro Max" style="width: 150%; height: 300px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title">iPhone 13 Pro Max</h5>
          <p class="card-text">Pantalla Super Retina XDR, 256 GB, Cámara 48MP, Pantalla 6.7, 4.5 G"</p>
          <p class="text-success fw-bold">$49,999</p>
          <form method="POST" action="carrito.php" style="display: inline;">
            <input type="hidden" name="accion" value="agregar">
            <input type="hidden" name="id" value="2">
            <input type="hidden" name="nombre" value="iPhone 13 Pro Max">
            <input type="hidden" name="precio" value="49999.00">
            <input type="hidden" name="imagen" value="iphone13promax.jpg">
            <input type="hidden" name="redirect" value="index.php">
            <button type="submit" class="btn btn-primary w-100">
              <i class="bi bi-cart-plus"></i> Agregar al carrito
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3 mt-4">
  <p>&copy; 2025 MKTECH. Todos los derechos reservados.</p>
  <p> Tel. 809-843-8090 | Plaza Hadassa, La Vega</p>

</footer>

<!-- Bootstrap JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Mostrar notificación si se agregó un producto al carrito
<?php if (isset($_GET['added'])): ?>
setTimeout(function() {
    const notification = document.createElement('div');
    notification.className = 'alert alert-success alert-dismissible fade show position-fixed';
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        <i class="bi bi-check-circle"></i> Producto agregado al carrito exitosamente
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(notification);
    
    // Auto-remover después de 3 segundos
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
}, 500);
<?php endif; ?>
</script>

</body>

</html>
