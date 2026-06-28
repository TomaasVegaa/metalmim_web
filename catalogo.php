<?php
/**
 * MetalMim - Catálogo Público
 */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/whatsapp.php';

$categorias = getCategorias();
$filtroCategoria = $_GET['categoria'] ?? null;
$busqueda = $_GET['q'] ?? null;

$filters = [];
if ($filtroCategoria) $filters['categoria_id'] = $filtroCategoria;
if ($busqueda) $filters['busqueda'] = $busqueda;

$productos = getProductos($filters);
$whatsappUrl = whatsappUrl(WHATSAPP_DEFAULT_MSG);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - <?= SITE_NAME ?></title>
    <meta name="description" content="Explorá nuestro catálogo completo de muebles de mimbre artesanales.">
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
                <li class="nav-item"><a class="nav-link active" href="<?= SITE_URL ?>/catalogo.php">Catálogo</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/sobre-nosotros.php">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/contacto.php">Contacto</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Header -->
<section class="section" style="padding-top: 2rem; padding-bottom: 1rem;">
    <div class="container">
        <h1 class="section-title">Catálogo</h1>
        <p class="section-subtitle">Explorá todos nuestros muebles de mimbre artesanales</p>
    </div>
</section>

<!-- Filtros -->
<section style="padding-bottom: 2rem;">
    <div class="container">
        <div class="catalog-filters">
            <div class="row align-items-center g-3">
                <div class="col-md-8">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="catalogo.php" class="filter-btn <?= !$filtroCategoria ? 'active' : '' ?>">Todos</a>
                        <?php foreach ($categorias as $cat): ?>
                        <a href="catalogo.php?categoria=<?= $cat['id'] ?>" 
                           class="filter-btn <?= $filtroCategoria == $cat['id'] ? 'active' : '' ?>">
                            <?= sanitize($cat['nombre']) ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <form onsubmit="event.preventDefault(); searchCatalog(this.q.value);">
                        <div style="position: relative;">
                            <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-gray);"></i>
                            <input type="text" name="q" class="search-input" placeholder="Buscar productos..." 
                                   value="<?= sanitize($busqueda ?? '') ?>">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Productos -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <?php if (empty($productos)): ?>
        <div class="text-center py-5">
            <i class="fas fa-box-open" style="font-size: 3rem; color: var(--color-border);"></i>
            <h3 class="mt-3" style="color: var(--color-gray);">No se encontraron productos</h3>
            <p style="color: var(--color-accent);">Intentá con otros filtros o <a href="catalogo.php">ver todo el catálogo</a></p>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($productos as $producto): 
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
                        <?php if ($disponible): ?>
                        <span class="product-badge">Stock disponible</span>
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
        <?php endif; ?>
    </div>
</section>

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
