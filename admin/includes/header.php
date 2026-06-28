<?php
/**
 * MetalMim Admin - Header
 */
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>

<div class="admin-wrapper">
    <!-- Sidebar -->
    <nav class="admin-sidebar">
        <div class="sidebar-brand">
            <a href="index.php">Metal<span>Mim</span></a>
            <small>Admin</small>
        </div>
        <ul class="sidebar-nav">
            <li><a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="productos.php" class="<?= basename($_SERVER['PHP_SELF']) == 'productos.php' ? 'active' : '' ?>"><i class="fas fa-box"></i> Productos</a></li>
            <li><a href="categorias.php" class="<?= basename($_SERVER['PHP_SELF']) == 'categorias.php' ? 'active' : '' ?>"><i class="fas fa-layer-group"></i> Categorías</a></li>
            <li><a href="stock.php" class="<?= basename($_SERVER['PHP_SELF']) == 'stock.php' ? 'active' : '' ?>"><i class="fas fa-warehouse"></i> Stock</a></li>
            <li><a href="imagenes.php" class="<?= basename($_SERVER['PHP_SELF']) == 'imagenes.php' ? 'active' : '' ?>"><i class="fas fa-images"></i> Imágenes</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="logout.php" class="btn btn-sm btn-outline-danger w-100">
                <i class="fas fa-sign-out-alt me-1"></i> Salir
            </a>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="admin-main">
        <!-- Top Bar -->
        <div class="admin-topbar">
            <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small">Bienvenido,</span>
                <strong class="small"><?= sanitize($_SESSION['admin_name']) ?></strong>
            </div>
        </div>
        
        <div class="admin-content">
