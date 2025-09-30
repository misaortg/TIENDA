<?php
require_once 'includes/carrito.php';

// Procesar formulario de contacto
$mensaje_enviado = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_contacto'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $asunto = trim($_POST['asunto'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');
    
    // Validación básica
    if (empty($nombre) || empty($email) || empty($mensaje)) {
        $error = 'Por favor, completa todos los campos obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Por favor, ingresa un email válido.';
    } else {
        // Aquí se procesaría el envío del email
        // Por ahora simulamos el envío exitoso
        $mensaje_enviado = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - MK Tech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .contact-hero {
            background: linear-gradient(135deg, #5080d8ff 0%, #3888e4ff 100%);
            color: white;
            padding: 4rem 0;
        }
        
        .contact-card {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        
        .contact-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 1rem;
        }
        
        .contact-icon.location {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            color: white;
        }
        
        .contact-icon.phone {
            background: linear-gradient(45deg, #2ed573, #1e90ff);
            color: white;
        }
        
        .contact-icon.clock {
            background: linear-gradient(45deg, #ffa502, #ff6348);
            color: white;
        }
        
        .contact-icon.email {
            background: linear-gradient(45deg, #3742fa, #2f3542);
            color: white;
        }
        
        .social-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            transition: all 0.3s ease;
            text-decoration: none;
            color: white;
        }
        
        .social-icon:hover {
            transform: scale(1.1);
            color: white;
        }
        
        .social-icon.instagram {
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
        }
        
        .social-icon.whatsapp {
            background: linear-gradient(45deg, #25d366, #128c7e);
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-contact {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-contact:hover {
            background: linear-gradient(45deg, #764ba2, #667eea);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .map-container {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .info-item {
            padding: 1rem;
            border-left: 4px solid #667eea;
            background: #f8f9fa;
            border-radius: 0 10px 10px 0;
            margin-bottom: 1rem;
        }
        
        .info-item h5 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        
        .success-message {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            border: none;
            border-radius: 10px;
        }
        
        .error-message {
            background: linear-gradient(45deg, #dc3545, #c82333);
            color: white;
            border: none;
            border-radius: 10px;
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
                <li class="nav-item"><a class="nav-link active" href="contacto.php">Contacto</a></li>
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

<!-- Hero Section -->
<div class="contact-hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">
            <i class="bi bi-chat-dots"></i>
            Contáctanos
        </h1>
        <p class="lead">Estamos aquí para ayudarte. ¡No dudes en contactarnos!</p>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <!-- Información de Contacto -->
        <div class="col-lg-4 mb-4">
            <h2 class="mb-4 text-primary">
                <i class="bi bi-info-circle"></i>
                Información de Contacto
            </h2>
            
            <div class="card contact-card mb-4">
                <div class="card-body text-center">
                    <div class="contact-icon location">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <h5>Dirección</h5>
                    <p class="text-muted">Plaza Hadassa, calle señoritas villa, La Vega</p>
                </div>
            </div>
            
            <div class="card contact-card mb-4">
                <div class="card-body text-center">
                    <div class="contact-icon phone">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <h5>Teléfono</h5>
                    <p class="text-muted">
                        <a href="tel:809-843-8090" class="text-decoration-none">809-843-8090</a>
                    </p>
                </div>
            </div>
            
            <div class="card contact-card mb-4">
                <div class="card-body text-center">
                    <div class="contact-icon clock">
                        <i class="bi bi-clock"></i>
                    </div>
                    <h5>Horario de Atención</h5>
                    <p class="text-muted">9:00 AM - 6:00 PM</p>
                    <small class="text-muted">Lunes a Sábado</small>
                </div>
            </div>
            
            <div class="card contact-card mb-4">
                <div class="card-body text-center">
                    <div class="contact-icon email">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <h5>Email</h5>
                    <p class="text-muted">
                        <a href="mailto:info@mktech.com" class="text-decoration-none">info@mktech.com</a>
                    </p>
                </div>
            </div>
            
            <!-- Redes Sociales -->
            <div class="card contact-card">
                <div class="card-body text-center">
                    <h5 class="mb-3">Síguenos en Redes Sociales</h5>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="https://www.instagram.com/tiendamk.lv?igsh=MmlnODdwcDNjYnU3" 
                           target="_blank" 
                           class="social-icon instagram"
                           title="Síguenos en Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="https://chat.whatsaap.com/BbgfGnSof6u55N2hJf71Cl" 
                           target="_blank" 
                           class="social-icon whatsapp"
                           title="Chatea con nosotros en WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Formulario de Contacto -->
        <div class="col-lg-8">
            <div class="card contact-card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-send"></i>
                        Envíanos un Mensaje
                    </h4>
                </div>
                <div class="card-body">
                    <?php if ($mensaje_enviado): ?>
                        <div class="alert success-message">
                            <i class="bi bi-check-circle"></i>
                            ¡Gracias por tu mensaje! Nos pondremos en contacto contigo pronto.
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert error-message">
                            <i class="bi bi-exclamation-triangle"></i>
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label">
                                    <i class="bi bi-person"></i> Nombre Completo *
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="nombre" 
                                       name="nombre" 
                                       value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>"
                                       required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope"></i> Email *
                                </label>
                                <input type="email" 
                                       class="form-control" 
                                       id="email" 
                                       name="email" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                       required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label">
                                    <i class="bi bi-telephone"></i> Teléfono
                                </label>
                                <input type="tel" 
                                       class="form-control" 
                                       id="telefono" 
                                       name="telefono" 
                                       value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="asunto" class="form-label">
                                    <i class="bi bi-chat"></i> Asunto
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="asunto" 
                                       name="asunto" 
                                       value="<?php echo htmlspecialchars($_POST['asunto'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="mensaje" class="form-label">
                                <i class="bi bi-chat-text"></i> Mensaje *
                            </label>
                            <textarea class="form-control" 
                                      id="mensaje" 
                                      name="mensaje" 
                                      rows="5" 
                                      placeholder="Cuéntanos en qué podemos ayudarte..."
                                      required><?php echo htmlspecialchars($_POST['mensaje'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" 
                                    name="enviar_contacto" 
                                    class="btn btn-contact text-white">
                                <i class="bi bi-send"></i>
                                Enviar Mensaje
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Mapa y Información Adicional -->
    <div class="row mt-5">
        <div class="col-12">
            <h2 class="mb-4 text-primary">
                <i class="bi bi-map"></i>
                Ubicación
            </h2>
        </div>
        
        <div class="col-lg-8 mb-4">
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3784.1234567890123!2d-70.5284!3d19.2222!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTnCsDEzJzIwLjAiTiA3MMKwMzEnNDIuMiJX!5e0!3m2!1ses!2sdo!4v1234567890123"
                    width="100%" 
                    height="400" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="info-item">
                <h5><i class="bi bi-geo-alt text-primary"></i> Cómo Llegar</h5>
                <p class="mb-0">Nos encontramos en Plaza Hadassa, en el corazón de La Vega. Fácil acceso desde cualquier parte de la ciudad.</p>
            </div>
            
            <div class="info-item">
                <h5><i class="bi bi-p-circle text-primary"></i> Estacionamiento</h5>
                <p class="mb-0">Contamos con estacionamiento gratuito para nuestros clientes en el área de la plaza.</p>
            </div>
            
            <div class="info-item">
                <h5><i class="bi bi-people text-primary"></i> Atención Personalizada</h5>
                <p class="mb-0">Nuestro equipo está capacitado para brindarte la mejor asesoría en tecnología.</p>
            </div>
            
            <div class="info-item">
                <h5><i class="bi bi-shield-check text-primary"></i> Garantía</h5>
                <p class="mb-0">Todos nuestros productos cuentan con garantía oficial y soporte técnico especializado.</p>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>&copy; 2025 MKTECH. Todos los derechos reservados.</p>
    <p>Tel. 809-843-8090 | Plaza Hadassa, La Vega</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Animación para los iconos de contacto
document.addEventListener('DOMContentLoaded', function() {
    const contactCards = document.querySelectorAll('.contact-card');
    
    contactCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 200);
    });
});

// Validación del formulario
document.querySelector('form').addEventListener('submit', function(e) {
    const nombre = document.getElementById('nombre').value.trim();
    const email = document.getElementById('email').value.trim();
    const mensaje = document.getElementById('mensaje').value.trim();
    
    if (!nombre || !email || !mensaje) {
        e.preventDefault();
        alert('Por favor, completa todos los campos obligatorios.');
        return false;
    }
    
    if (!email.includes('@')) {
        e.preventDefault();
        alert('Por favor, ingresa un email válido.');
        return false;
    }
});
</script>

</body>
</html> 