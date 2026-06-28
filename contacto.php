<?php
/**
 * MetalMim - Contacto
 */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/whatsapp.php';

$whatsappUrl = whatsappUrl(WHATSAPP_DEFAULT_MSG);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - <?= SITE_NAME ?></title>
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
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/sobre-nosotros.php">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link active" href="<?= SITE_URL ?>/contacto.php">Contacto</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="section" style="padding-top: 2rem;">
    <div class="container">
        <h1 class="section-title text-center">Contacto</h1>
        <p class="section-subtitle text-center">¿Tenés preguntas? Escribinos y te respondemos a la brevedad.</p>
        
        <div class="row g-4 mt-4">
            <div class="col-md-4">
                <div class="contact-card">
                    <i class="fab fa-whatsapp"></i>
                    <h5>WhatsApp</h5>
                    <p>La forma más rápida de comunicarte con nosotros</p>
                    <a href="<?= $whatsappUrl ?>" target="_blank" class="btn btn-primary-custom btn-sm mt-2">
                        Abrir WhatsApp
                    </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card">
                    <i class="fab fa-instagram"></i>
                    <h5>Instagram</h5>
                    <p>Seguinos para ver novedades y proyectos</p>
                    <a href="https://instagram.com/metalmim_tuc" target="_blank" class="btn btn-primary-custom btn-sm mt-2">
                        @metalmim_tuc
                    </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h5>Visitanos</h5>
                    <p>Raúl Columbres 123<br>Tucumán, Argentina</p>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-lg-8 mx-auto">
                <div class="contact-card" style="text-align: left;">
                    <h5 class="text-center mb-4"><i class="fas fa-comments me-2" style="color: var(--color-gold);"></i>Escribinos directamente</h5>
                    <form id="contactForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nombre</label>
                                <input type="text" class="form-control" required placeholder="Tu nombre">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control" required placeholder="tu@email.com">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Mensaje</label>
                                <textarea class="form-control" rows="4" required placeholder="¿En qué podemos ayudarte?"></textarea>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary-custom">
                                    <i class="fab fa-whatsapp me-2"></i>Enviar por WhatsApp
                                </button>
                            </div>
                        </div>
                    </form>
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
<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const nombre = this.querySelector('input[type="text"]').value;
    const email = this.querySelector('input[type="email"]').value;
    const msg = this.querySelector('textarea').value;
    const text = `Hola, soy ${nombre} (${email}). ${msg}`;
    window.open('https://wa.me/<?= WHATSAPP_NUMBER ?>?text=' + encodeURIComponent(text), '_blank');
});
</script>
<script src="assets/js/main.js"></script>
</body>
</html>
