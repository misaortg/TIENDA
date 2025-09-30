<?php 
include '../includes/db.php';
include '../includes/carrito.php';

// Obtener todos los productos de la base de datos
$sql = "SELECT * FROM productos ORDER BY categoria, Nombre_pro";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - MK Tech</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="productos.css" rel="stylesheet">
    <style>
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .product-image {
            height: 250px;
            object-fit: cover;
        }
        .price {
            font-size: 1.25rem;
            font-weight: bold;
        }
        .category-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1;
        }
        .cart-badge {
            position: relative;
        }
        .cart-badge .badge {
            position: absolute;
            top: -8px;
            right: -8px;
            font-size: 0.7rem;
        }
    </style>
</head>
<body>

<!-- NAVEGACIÓN -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="../index.php">MK Tech</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="../index.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link active" href="productos.php">Productos</a></li>
        <li class="nav-item">
          <a class="nav-link cart-badge" href="../carrito.php">
            <i class="bi bi-cart3"></i> Carrito
            <?php if (!carritoVacio()): ?>
              <span class="badge bg-danger"><?php echo obtenerCantidadTotal(); ?></span>
            <?php endif; ?>
          </a>
        </li>
        <li class="nav-item"><a class="nav-link" href="../contacto.php">Contacto</a></li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="login.php" title="Administrador">
            <i class="bi bi-person-circle" style="font-size: 1.5rem;"></i>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- CABECERA -->
<div class="bg-primary text-white text-center py-4">
  <div class="container">
    <h1 class="display-4">Nuestros Productos</h1>
    <p class="lead">Descubre nuestra amplia gama de productos tecnológicos</p>
  </div>
</div>

<!-- FILTROS Y BÚSQUEDA -->
<div class="container mt-4">
  <div class="row mb-4">
    <div class="col-md-6">
      <div class="input-group">
        <input type="text" class="form-control" id="searchInput" placeholder="Buscar productos...">
        <button class="btn btn-outline-secondary" type="button">
          <i class="bi bi-search"></i>
        </button>
      </div>
    </div>
    <div class="col-md-6">
      <select class="form-select" id="categoryFilter">
        <option value="">Todas las categorías</option>
        <option value="celulares">Celulares</option>
        <option value="laptops">Laptops</option>
        <option value="televisores">Televisores</option>
        <option value="accesorios">Accesorios</option>
        <option value="tablets">Tablets</option>
      </select>
    </div>
  </div>
</div>

<!-- PRODUCTOS -->
<div class="container mb-5">
  <?php if ($result->num_rows > 0): ?>
    <div class="row" id="productsContainer">
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4 product-item" 
             data-name="<?php echo strtolower($row['Nombre_pro']); ?>"
             data-category="<?php echo strtolower($row['categoria']); ?>">
          <div class="card product-card h-100">
            <!-- Badge de categoría -->
            <span class="badge bg-primary category-badge"><?php echo ucfirst($row['categoria']); ?></span>
            
            <!-- Imagen del producto -->
            <img src="../img/<?php echo $row['imagen']; ?>" 
                 class="card-img-top product-image" 
                 alt="<?php echo $row['Nombre_pro']; ?>"
                 onerror="this.src='../img/default-product.jpg'">
            
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?php echo $row['Nombre_pro']; ?></h5>
              <p class="card-text text-muted"><?php echo $row['descripcion']; ?></p>
              
              <div class="mt-auto">
                <p class="price text-success mb-3">$<?php echo number_format($row['precio'], 2); ?></p>
                
                <div class="d-grid gap-2">
                  <form method="POST" action="../includes/carrito.php" style="display: inline;">
                    <input type="hidden" name="accion" value="agregar">
                    <input type="hidden" name="id" value="<?php echo $row['ID_pro']; ?>">
                    <input type="hidden" name="nombre" value="<?php echo htmlspecialchars($row['Nombre_pro']); ?>">
                    <input type="hidden" name="precio" value="<?php echo $row['precio']; ?>">
                    <input type="hidden" name="imagen" value="<?php echo $row['imagen']; ?>">
                    <input type="hidden" name="redirect" value="<?php echo $_SERVER['REQUEST_URI']; ?>">
                    <button type="submit" class="btn btn-primary">
                      <i class="bi bi-cart-plus"></i> Agregar al carrito
                    </button>
                  </form>
                 
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <!-- Mensaje cuando no hay productos -->
    <div class="text-center py-5">
      <i class="bi bi-box-seam display-1 text-muted"></i>
      <h3 class="mt-3">No hay productos disponibles</h3>
      <p class="text-muted">Por el momento no tenemos productos en nuestro catálogo.</p>
      <a href="../index.php" class="btn btn-primary">Volver al inicio</a>
    </div>
  <?php endif; ?>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>&copy; 2025 MKTECH. Todos los derechos reservados.</p>
    <p>Tel. 809-843-8090 | Plaza Hadassa, La Vega</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- JavaScript para funcionalidad -->
<script>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
   

<?php if (isset($_GET['added'])): ?>

<?php endif; ?>
</script>

</body>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchInput");
    const categoryFilter = document.getElementById("categoryFilter");
    const productItems = document.querySelectorAll(".product-item");

    function filtrarProductos() {
      const texto = searchInput.value.toLowerCase();
      const categoria = categoryFilter.value.toLowerCase();

      productItems.forEach(item => {
        const nombre = item.getAttribute("data-name");
        const cat = item.getAttribute("data-category");

        const coincideTexto = nombre.includes(texto);
        const coincideCategoria = !categoria || cat === categoria;

        if (coincideTexto && coincideCategoria) {
          item.style.display = "block";
        } else {
          item.style.display = "none";
        }
      });
    }

    // Ejecutar al escribir en la barra de búsqueda
    searchInput.addEventListener("input", filtrarProductos);

    // Ejecutar al cambiar el filtro de categoría
    categoryFilter.addEventListener("change", filtrarProductos);
  });
</script>

</html>
