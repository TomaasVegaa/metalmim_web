<?php
/**
 * MetalMim - Página 404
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
    <title>Página no encontrada - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-metalmim sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= SITE_URL ?>/">Metal<span>Mim</span></a>
    </div>
</nav>

<section class="section text-center" style="min-height: 60vh; display: flex; align-items: center;">
    <div class="container">
        <h1 style="font-size: 6rem; font-weight: 800; color: var(--color-border);">404</h1>
        <h2 class="mb-3" style="color: var(--color-primary-dark);">Página no encontrada</h2>
        <p class="mb-4" style="color: var(--color-gray);">La página que buscás no existe o fue movida.</p>
        <a href="index.php" class="btn btn-primary-custom me-2">Volver al Inicio</a>
        <a href="catalogo.php" class="btn btn-outline-custom">Ver Catálogo</a>
    </div>
</section>

<a href="<?= $whatsappUrl ?>" target="_blank" class="whatsapp-float" title="Contactanos por WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
