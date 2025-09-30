<?php
require_once 'includes/carrito.php';
require_once 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - MK Tech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="carrito.css" rel="stylesheet">
    <style>
        .cart-item {
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }
        .cart-item:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .quantity-control {
            max-width: 120px;
        }
        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        .empty-cart {
            padding: 4rem 2rem;
            text-align: center;
        }
        .empty-cart i {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 1rem;
        }
        .total-section {
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            border-radius: 15px;
            padding: 2rem;
        }
        .btn-quantity {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">MK Tech</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="admin/productos.php">Productos</a></li>
                <li class="nav-item"><a class="nav-link active" href="carrito.php">Carrito</a></li>
                <li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
            </ul>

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

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="bi bi-cart3 text-primary"></i>
                Carrito de Compras
            </h1>
        </div>
    </div>

    <?php if (carritoVacio()): ?>
        <!-- Carrito vacío -->
        <div class="empty-cart">
            <i class="bi bi-cart-x"></i>
            <h3>Tu carrito está vacío</h3>
            <p class="text-muted">Agrega algunos productos para comenzar a comprar</p>
            <a href="admin/productos.php" class="btn btn-primary btn-lg">
                <i class="bi bi-shop"></i>
                Ver Productos
            </a>
        </div>
    <?php else: ?>
        <!-- Productos en el carrito -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-bag"></i>
                            Productos (<?php echo obtenerCantidadTotal(); ?>)
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <?php foreach (obtenerProductosCarrito() as $item): ?>
                            <div class="cart-item p-3 border-bottom">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <img src="img/<?php echo htmlspecialchars($item['imagen']); ?>" 
                                             alt="<?php echo htmlspecialchars($item['nombre']); ?>" 
                                             class="product-image">
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($item['nombre']); ?></h6>
                                        <p class="text-muted mb-0">Precio unitario: $<?php echo number_format($item['precio'], 2); ?></p>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-flex align-items-center quantity-control">
                                            <form method="POST" class="d-flex align-items-center" style="width: 100%;">
                                                <input type="hidden" name="accion" value="actualizar">
                                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                <button type="submit" class="btn btn-outline-secondary btn-quantity" 
                                                        onclick="this.form.cantidad.value = Math.max(1, <?php echo $item['cantidad']; ?> - 1)">
                                                    <i class="bi bi-dash"></i>
                                                </button>
                                                <input type="number" name="cantidad" value="<?php echo $item['cantidad']; ?>" 
                                                       class="form-control text-center mx-2" min="1" max="99"
                                                       onchange="this.form.submit()">
                                                <button type="submit" class="btn btn-outline-secondary btn-quantity"
                                                        onclick="this.form.cantidad.value = <?php echo $item['cantidad']; ?> + 1">
                                                    <i class="bi bi-plus"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <h6 class="text-success mb-0">
                                            $<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?>
                                        </h6>
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                    onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="card-footer">
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="accion" value="vaciar">
                            <button type="submit" class="btn btn-outline-danger" 
                                    onclick="return confirm('¿Estás seguro de vaciar el carrito?')">
                                <i class="bi bi-trash"></i>
                                Vaciar Carrito
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Resumen del pedido -->
            <div class="col-lg-4">
                <div class="total-section">
                    <h4 class="mb-3">
                        <i class="bi bi-receipt"></i>
                        Resumen del Pedido
                    </h4>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span>$<?php echo number_format(obtenerTotal(), 2); ?></span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Envío:</span>
                        <span class="text-success">Gratis</span>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong class="text-primary fs-5">$<?php echo number_format(obtenerTotal(), 2); ?></strong>
                    </div>
                    
                    <div class="d-grid gap-2">
                       <form action="infopago.php" method="GET">
  <button class="btn btn-success btn-lg">
    <i class="bi bi-credit-card"></i> Proceder al Pago
  </button>
  
</form>

                        <a href="admin/productos.php" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left"></i>
                            Seguir Comprando
                        </a>
                    </div>
                    
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="bi bi-shield-check"></i>
                            Compra segura con envío gratis
                        </small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>


<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>&copy; 2025 MKTECH. Todos los derechos reservados.</p>
    <p>Tel. 829-523-7865</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>


// Actualizar automáticamente cuando cambie la cantidad
document.querySelectorAll('input[name="cantidad"]').forEach(input => {
    input.addEventListener('change', function() {
        if (this.value < 1) {
            this.value = 1;
        }
    });
});
</script>

</body>
</html> 