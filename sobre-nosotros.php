<?php
/**
 * MetalMim - Sobre Nosotros
 */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/whatsapp.php';

$categorias = getCategorias();
$whatsappUrl = whatsappUrl(WHATSAPP_DEFAULT_MSG);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nosotros - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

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
                <li class="nav-item"><a class="nav-link active" href="<?= SITE_URL ?>/sobre-nosotros.php">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/contacto.php">Contacto</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero-section" style="min-height: 50vh;">
    <div class="container text-center">
        <h1 class="hero-title">Nuestra <span>Historia</span></h1>
        <p class="hero-subtitle mx-auto" style="max-width: 600px;">
            En MetalMim, cada mueble cuenta una historia. Somos una fábrica familiar de muebles de mimbre artesanales ubicada en Tucumán, Argentina.
        </p>
    </div>
</section>

<section class="section about-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="section-title">Tradición y Calidad</h2>
                <p style="color: var(--color-gray); line-height: 1.8; font-size: 1.05rem;">
                    Desde我们的 talleres en Raúl Columbres 123, elaboramos cada pieza con técnicas artesanales transmitidas de generación en generación. Nuestro mimbre es seleccionado cuidadosamente para garantizar durabilidad y belleza en cada mueble.
                </p>
                <p style="color: var(--color-gray); line-height: 1.8; font-size: 1.05rem;">
                    Trabajamos con el compromiso de ofrecer muebles que no solo son funcionales, sino que también transforman cualquier espacio en un ambiente cálido y acogedor.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="hero-video">
                    <video autoplay muted loop playsinline>
                        <source src="img/videos/video-fabrica.mp4" type="video/mp4">
                    </video>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Nuestros Valores</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-3 fade-in">
                <div class="about-feature">
                    <i class="fas fa-hand-sparkles"></i>
                    <h4>Artesanal</h4>
                    <p>Cada pieza es elaborada a mano por artesanos expertos.</p>
                </div>
            </div>
            <div class="col-md-3 fade-in">
                <div class="about-feature">
                    <i class="fas fa-leaf"></i>
                    <h4>Sustentable</h4>
                    <p>Utilizamos materiales naturales y procesos responsables.</p>
                </div>
            </div>
            <div class="col-md-3 fade-in">
                <div class="about-feature">
                    <i class="fas fa-heart"></i>
                    <h4>Pasión</h4>
                    <p>Amamos lo que hacemos y se refleja en cada detalle.</p>
                </div>
            </div>
            <div class="col-md-3 fade-in">
                <div class="about-feature">
                    <i class="fas fa-shield-halved"></i>
                    <h4>Garantía</h4>
                    <p>Respaldamos la calidad de cada producto que fabricamos.</p>
                </div>
            </div>
        </div>
    </div>
</section>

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
