<?php
/**
 * MetalMim Admin - Dashboard
 */
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$stats = [];

$stmt = $db->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1");
$stats['productos'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM categorias WHERE activo = 1");
$stats['categorias'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COALESCE(SUM(cantidad), 0) as total FROM stock");
$stats['stock_total'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM stock WHERE cantidad <= stock_minimo AND cantidad > 0");
$stock_bajo = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM stock WHERE cantidad = 0");
$stats['sin_stock'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM consultas_whatsapp");
$stats['consultas'] = $stmt->fetch()['total'];

$stock_bajo_lista = $db->query("
    SELECT p.nombre, p.slug, s.cantidad, s.stock_minimo, pv.nombre_variante
    FROM stock s 
    JOIN productos p ON s.producto_id = p.id
    LEFT JOIN producto_variantes pv ON s.variante_id = pv.id
    WHERE s.cantidad <= s.stock_minimo
    ORDER BY s.cantidad ASC
    LIMIT 10
")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Dashboard</h4>
        <small class="text-muted">Bienvenido, <?= sanitize($_SESSION['admin_name']) ?></small>
    </div>
    <a href="../index.php" target="_blank" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-external-link-alt me-1"></i> Ver web
    </a>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(93,64,55,0.1); color: var(--color-primary);">
                <i class="fas fa-box"></i>
            </div>
            <div>
                <div class="stat-number"><?= $stats['productos'] ?></div>
                <div class="stat-label">Productos</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(200,169,110,0.1); color: var(--color-gold);">
                <i class="fas fa-layer-group"></i>
            </div>
            <div>
                <div class="stat-number"><?= $stats['categorias'] ?></div>
                <div class="stat-label">Categorías</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(76,175,80,0.1); color: var(--color-success);">
                <i class="fas fa-warehouse"></i>
            </div>
            <div>
                <div class="stat-number"><?= $stats['stock_total'] ?></div>
                <div class="stat-label">Stock Total</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(229,57,53,0.1); color: var(--color-danger);">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <div class="stat-number"><?= $stock_bajo + $stats['sin_stock'] ?></div>
                <div class="stat-label">Alertas Stock</div>
            </div>
        </div>
    </div>
</div>

<!-- Stock Bajo -->
<?php if (!empty($stock_bajo_lista)): ?>
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Stock Bajo</h6>
        <a href="stock.php" class="btn btn-sm btn-outline-primary">Gestionar Stock</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Producto</th>
                        <th>Variante</th>
                        <th>Stock Actual</th>
                        <th>Stock Mínimo</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stock_bajo_lista as $item): ?>
                    <tr>
                        <td><strong><?= sanitize($item['nombre']) ?></strong></td>
                        <td><?= sanitize($item['nombre_variante'] ?? '-') ?></td>
                        <td><span class="fw-bold"><?= $item['cantidad'] ?></span></td>
                        <td><?= $item['stock_minimo'] ?></td>
                        <td>
                            <?php if ($item['cantidad'] == 0): ?>
                            <span class="badge bg-danger">Sin stock</span>
                            <?php else: ?>
                            <span class="badge bg-warning">Bajo</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Quick Actions -->
<div class="row g-3">
    <div class="col-md-4">
        <a href="productos.php" class="text-decoration-none">
            <div class="card text-center py-4 quick-action">
                <i class="fas fa-box fa-2x mb-2" style="color: var(--color-primary);"></i>
                <h6 class="fw-bold mb-1">Productos</h6>
                <small class="text-muted">Agregar, editar, eliminar</small>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="stock.php" class="text-decoration-none">
            <div class="card text-center py-4 quick-action">
                <i class="fas fa-warehouse fa-2x mb-2" style="color: var(--color-gold);"></i>
                <h6 class="fw-bold mb-1">Stock</h6>
                <small class="text-muted">Gestionar inventario</small>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="categorias.php" class="text-decoration-none">
            <div class="card text-center py-4 quick-action">
                <i class="fas fa-layer-group fa-2x mb-2" style="color: var(--color-success);"></i>
                <h6 class="fw-bold mb-1">Categorías</h6>
                <small class="text-muted">Organizar productos</small>
            </div>
        </a>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
