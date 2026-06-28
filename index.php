<?php
/**
 * MetalMim - Homepage
 */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/whatsapp.php';

$categorias = getCategorias();
$productosDestacados = getProductosDestacados(6);
$whatsappUrl = whatsappUrl(WHATSAPP_DEFAULT_MSG);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - Muebles de Mimbre Artesanales en Tucumán</title>
    <meta name="description" content="Fábrica de muebles de mimbre artesanales. Sillones, sillas, desayunadores y más. Envíos a todo el país.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-metalmim sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= SITE_URL ?>/admin/login.php">Metal<span>Mim</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="<?= SITE_URL ?>/">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/catalogo.php">Catálogo</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/sobre-nosotros.php">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/contacto.php">Contacto</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <h1 class="hero-title">Muebles de mimbre <span>hechos a mano</span></h1>
                <p class="hero-subtitle">En MetalMim fabricamos muebles de mimbre artesanales con la calidad y terminación que tu hogar merece. Cada pieza es única.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="catalogo.php" class="btn btn-primary-custom">
                        <i class="fas fa-eye me-2"></i>Ver Catálogo
                    </a>
                    <a href="<?= $whatsappUrl ?>" target="_blank" class="btn btn-outline-custom">
                        <i class="fab fa-whatsapp me-2"></i>Contactanos
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-video">
                    <img src="img/hero/hero-banner.jpeg" alt="MetalMim - Muebles de mimbre artesanales" style="width:100%; border-radius: var(--radius-lg);">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Productos Destacados -->
<section class="section">
    <div class="container">
        <div class="text-center fade-in">
            <h2 class="section-title">Nuestros Productos</h2>
            <p class="section-subtitle">Piezas artesanales que transforman cualquier espacio</p>
        </div>
        
        <div class="row g-4">
            <?php foreach ($productosDestacados as $producto): 
                $imagenes = getImagenesProducto($producto['id']);
                $imgPrincipal = !empty($imagenes) ? $imagenes[0]['imagen_url'] : 'img/placeholders/producto-default.jpg';
                $stock = getStockProducto($producto['id']);
                $disponible = $stock && $stock['cantidad'] > 0;
            ?>
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="product-card">
                    <div class="product-card-img">
                        <a href="producto.php?slug=<?= $producto['slug'] ?>">
                            <img src="<?= $imgPrincipal ?>" alt="<?= sanitize($producto['nombre']) ?>">
                        </a>
                        <?php if ($producto['destacado']): ?>
                        <span class="product-badge">Destacado</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-card-body">
                        <div class="product-category"><?= sanitize($producto['categoria_nombre']) ?></div>
                        <h3 class="product-name">
                            <a href="producto.php?slug=<?= $producto['slug'] ?>"><?= sanitize($producto['nombre']) ?></a>
                        </h3>
                        <div class="product-price">
                            <?= formatPrice($producto['precio_minorista']) ?>
                            <small>/ menor</small>
                        </div>
                        <div class="product-actions">
                            <a href="<?= whatsappProductoUrl($producto) ?>" target="_blank" class="btn-product btn-whatsapp">
                                <i class="fab fa-whatsapp"></i> Consultar
                            </a>
                            <a href="producto.php?slug=<?= $producto['slug'] ?>" class="btn-product btn-detail">
                                <i class="fas fa-eye"></i> Ver más
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5 fade-in">
            <a href="catalogo.php" class="btn btn-primary-custom">
                Ver todo el catálogo <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Categorías -->
<section class="section" style="background: var(--color-light-gray);">
    <div class="container">
        <div class="text-center fade-in">
            <h2 class="section-title">Explorá por Categoría</h2>
            <p class="section-subtitle">Encontrá exactamente lo que necesitás</p>
        </div>
        
        <div class="row g-4">
            <?php foreach ($categorias as $cat): ?>
            <div class="col-md-6 col-lg-4 fade-in">
                <a href="catalogo.php?categoria=<?= $cat['id'] ?>" class="text-decoration-none">
                    <div class="category-card">
                        <img src="<?= $cat['imagen'] ?: 'img/placeholders/categoria-default.jpg' ?>" alt="<?= sanitize($cat['nombre']) ?>">
                        <div class="category-overlay">
                            <h3><?= sanitize($cat['nombre']) ?></h3>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Sobre Nosotros -->
<section class="section about-section">
    <div class="container">
        <div class="text-center fade-in">
            <h2 class="section-title">¿Por qué MetalMim?</h2>
            <p class="section-subtitle">Tradición artesanal con la calidad que merecés</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4 fade-in">
                <div class="about-feature">
                    <i class="fas fa-hand-sparkles"></i>
                    <h4>100% Artesanal</h4>
                    <p>Cada pieza es elaborada a mano por artesanos expertos con décadas de experiencia.</p>
                </div>
            </div>
            <div class="col-md-4 fade-in">
                <div class="about-feature">
                    <i class="fas fa-leaf"></i>
                    <h4>Materiales Naturales</h4>
                    <p>Utilizamos mimbre y madera de primera calidad, seleccionados cuidadosamente.</p>
                </div>
            </div>
            <div class="col-md-4 fade-in">
                <div class="about-feature">
                    <i class="fas fa-truck-fast"></i>
                    <h4>Envíos a Todo el País</h4>
                    <p>Recibí tu mueble en la puerta de tu casa con envío seguro y tracking.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="footer-brand">Metal<span>Mim</span></div>
                <p>Fábrica de muebles de mimbre artesanales en Tucumán. Calidad, diseño y tradición en cada pieza.</p>
                <div class="footer-social">
                    <a href="https://instagram.com/metalmim_tuc" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="<?= $whatsappUrl ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 mb-4">
                <h5>Navegación</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php">Inicio</a></li>
                    <li class="mb-2"><a href="catalogo.php">Catálogo</a></li>
                    <li class="mb-2"><a href="sobre-nosotros.php">Nosotros</a></li>
                    <li class="mb-2"><a href="contacto.php">Contacto</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4 mb-4">
                <h5>Categorías</h5>
                <ul class="list-unstyled">
                    <?php foreach ($categorias as $cat): ?>
                    <li class="mb-2"><a href="catalogo.php?categoria=<?= $cat['id'] ?>"><?= sanitize($cat['nombre']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4 mb-4">
                <h5>Contacto</h5>
                <p><i class="fas fa-map-marker-alt me-2"></i>Raúl Columbres 123, Tucumán</p>
                <p><i class="fab fa-instagram me-2"></i>@metalmim_tuc</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> MetalMim. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

<!-- WhatsApp Flotante -->
<a href="<?= $whatsappUrl ?>" target="_blank" class="whatsapp-float" title="Contactanos por WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
