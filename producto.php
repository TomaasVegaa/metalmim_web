<?php
/**
 * MetalMim - Ficha de Producto
 */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/whatsapp.php';

$slug = $_GET['slug'] ?? '';
$producto = getProductoBySlug($slug);

if (!$producto) {
    header("HTTP/1.0 404 Not Found");
    include '404.php';
    exit;
}

$imagenes = getImagenesProducto($producto['id']);
$variantes = getVariantesProducto($producto['id']);
$stock = getStockProducto($producto['id']);
$whatsappUrl = whatsappUrl(WHATSAPP_DEFAULT_MSG);
$imgPrincipal = !empty($imagenes) ? $imagenes[0]['imagen_url'] : 'img/placeholders/producto-default.jpg';

$videoUrl = null;
if (!empty($producto['video_url'])) {
    $videoUrl = $producto['video_url'];
} else {
    $videoMap = [
        'sillon-flor' => 'img/videos/video-sillon-flor.mp4',
        'silla-mimbre' => 'img/videos/video-silla-mimbre.mp4',
        'sillon-brasilero' => 'img/videos/video-sillon-brasilero.mp4',
        'camastro' => 'img/videos/video-camastro.mp4',
        'desayunador-4-banquetas' => 'img/videos/video-desayunador.mp4',
        'desayunador-2-banquetas' => 'img/videos/video-desayunador.mp4',
    ];
    $videoUrl = $videoMap[$producto['slug']] ?? null;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitize($producto['nombre']) ?> - <?= SITE_NAME ?></title>
    <meta name="description" content="<?= sanitize($producto['descripcion_corta']) ?>">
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
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/catalogo.php">Catálogo</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/sobre-nosotros.php">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/contacto.php">Contacto</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Breadcrumb -->
<section style="padding-top: 1rem; padding-bottom: 0.5rem;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="background: none; font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="index.php" style="color: var(--color-gray);">Inicio</a></li>
                <li class="breadcrumb-item"><a href="catalogo.php" style="color: var(--color-gray);">Catálogo</a></li>
                <li class="breadcrumb-item"><a href="catalogo.php?categoria=<?= $producto['categoria_id'] ?>" style="color: var(--color-gray);"><?= sanitize($producto['categoria_nombre']) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= sanitize($producto['nombre']) ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Producto -->
<section class="product-detail-section">
    <div class="container">
        <div class="row">
            <!-- Galería -->
            <div class="col-lg-6">
                <div class="product-gallery">
                    <div class="gallery-main">
                        <img src="<?= $imgPrincipal ?>" alt="<?= sanitize($producto['nombre']) ?>" id="gallery-main-img">
                    </div>
                    <?php if (count($imagenes) > 1): ?>
                    <div class="gallery-thumbnails">
                        <?php foreach ($imagenes as $i => $img): ?>
                        <div class="gallery-thumb <?= $i === 0 ? 'active' : '' ?>" data-index="<?= $i ?>">
                            <img src="<?= $img['imagen_url'] ?>" alt="<?= sanitize($img['alt_text'] ?? $producto['nombre']) ?>">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Info -->
            <div class="col-lg-6">
                <div class="product-info">
                    <span class="category-tag"><?= sanitize($producto['categoria_nombre']) ?></span>
                    <h1><?= sanitize($producto['nombre']) ?></h1>
                    
                    <p style="color: var(--color-gray); font-size: 1.05rem; margin-top: 1rem;">
                        <?= sanitize($producto['descripcion_corta']) ?>
                    </p>
                    
                    <!-- Precios -->
                    <div class="product-pricing">
                        <div class="price-row">
                            <span class="label"><i class="fas fa-tag me-2"></i>Precio Minorista</span>
                            <span class="price price-minorista"><?= formatPrice($producto['precio_minorista']) ?></span>
                        </div>
                        <hr style="margin: 0.5rem 0; border-color: var(--color-border);">
                        <div class="price-row mayorista">
                            <span class="label"><i class="fas fa-store me-2"></i>Precio Mayorista</span>
                            <span class="price price-mayorista"><?= formatPrice($producto['precio_mayorista']) ?></span>
                        </div>
                    </div>
                    
                    <!-- Variantes -->
                    <?php if (!empty($variantes)): ?>
                    <div class="variant-selector">
                        <label>Versión:</label>
                        <div class="variant-options">
                            <?php foreach ($variantes as $i => $var): ?>
                            <button type="button" class="variant-btn <?= $i === 0 ? 'active' : '' ?>"
                                    data-variant-id="<?= $var['id'] ?>"
                                    data-precio-minorista="<?= $var['precio_minorista'] ?>"
                                    data-precio-mayorista="<?= $var['precio_mayorista'] ?>">
                                <?= sanitize($var['nombre_variante']) ?>
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Stock -->
                    <div class="stock-status">
                        <?php if ($stock && $stock['cantidad'] > 0): ?>
                        <span class="stock-dot"></span>
                        <span class="stock-text">Stock disponible - Entrega inmediata</span>
                        <?php else: ?>
                        <span class="stock-dot sin-stock"></span>
                        <span class="stock-text">
                            Bajo pedido - <?= $stock['tiempo_fabricacion_dias'] ?? 15 ?> días de fabricación
                        </span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Especificaciones -->
                    <div class="product-specs">
                        <?php if ($producto['dimensiones']): ?>
                        <div class="spec-item">
                            <i class="fas fa-ruler-combined"></i>
                            <span class="spec-label">Dimensiones:</span>
                            <span class="spec-value"><?= sanitize($producto['dimensiones']) ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ($producto['material']): ?>
                        <div class="spec-item">
                            <i class="fas fa-leaf"></i>
                            <span class="spec-label">Material:</span>
                            <span class="spec-value"><?= sanitize($producto['material']) ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ($producto['colores_disponibles']): ?>
                        <div class="spec-item">
                            <i class="fas fa-palette"></i>
                            <span class="spec-label">Colores:</span>
                            <span class="spec-value"><?= sanitize($producto['colores_disponibles']) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- CTA WhatsApp -->
                    <div class="product-cta">
                        <a href="<?= whatsappProductoUrl($producto) ?>" target="_blank" class="btn-whatsapp-lg"
                           data-mensaje-template="Hola, me interesa el <?= urlencode($producto['nombre']) ?>. ¿Tienen stock disponible?">
                            <i class="fab fa-whatsapp"></i> Consultar por WhatsApp
                        </a>
                    </div>
                    
                    <p style="margin-top: 1rem; font-size: 0.85rem; color: var(--color-gray);">
                        <i class="fas fa-info-circle me-1"></i>
                        También podés escribirnos para consultas mayoristas. Atendemos revendedores.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Descripción completa -->
        <?php if ($producto['descripcion_larga']): ?>
        <div class="row mt-5">
            <div class="col-lg-8 mx-auto">
                <h3 style="font-weight: 700; color: var(--color-primary-dark); margin-bottom: 1rem;">Descripción</h3>
                <p style="color: var(--color-gray); line-height: 1.8; font-size: 1.05rem;">
                    <?= nl2br(sanitize($producto['descripcion_larga'])) ?>
                </p>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Video del producto -->
        <?php if ($videoUrl): ?>
        <div class="row mt-5">
            <div class="col-lg-8 mx-auto">
                <div class="product-video">
                    <h3><i class="fas fa-play-circle me-2" style="color: var(--color-gold);"></i>Video del Producto</h3>
                    <video controls style="width: 100%; border-radius: var(--radius-md);">
                        <source src="<?= $videoUrl ?>" type="video/mp4">
                        Tu navegador no soporta video.
                    </video>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Modal Zoom Imagen -->
<div class="zoom-modal">
    <span class="zoom-close">&times;</span>
    <img src="" alt="Zoom">
</div>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="footer-brand">Metal<span>Mim</span></div>
                <p>Fábrica de muebles de mimbre artesanales en Tucumán.</p>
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

<a href="<?= $whatsappUrl ?>" target="_blank" class="whatsapp-float" title="Contactanos por WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
