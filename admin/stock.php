<?php
/**
 * MetalMim Admin - Gestión de Stock
 */
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $message = 'Error de validación CSRF.';
    } else {
        $action = $_POST['action'] ?? '';
    
    if ($action === 'update') {
        $stock_id = (int)($_POST['stock_id'] ?? 0);
        $cantidad = max(0, (int)($_POST['cantidad'] ?? 0));
        $stock_minimo = max(0, (int)($_POST['stock_minimo'] ?? 0));
        $disponible = isset($_POST['disponible_entrega_inmediata']) ? 1 : 0;
        $tiempo_fabricacion = max(0, (int)($_POST['tiempo_fabricacion_dias'] ?? 0));
        
        $stmt = $db->prepare("UPDATE stock SET cantidad=?, stock_minimo=?, disponible_entrega_inmediata=?, tiempo_fabricacion_dias=? WHERE id=?");
        $stmt->execute([$cantidad, $stock_minimo, $disponible, $tiempo_fabricacion, $stock_id]);
        $message = 'Stock actualizado';
    }
    
    if ($action === 'add') {
        $producto_id = (int)$_POST['producto_id'];
        $variante_id = $_POST['variante_id'] ?: null;
        $cantidad = max(0, (int)$_POST['cantidad']);
        
        $existing = $db->prepare("SELECT id FROM stock WHERE producto_id = ? AND " . ($variante_id ? "variante_id = ?" : "variante_id IS NULL"));
        if ($variante_id) {
            $existing->execute([$producto_id, $variante_id]);
        } else {
            $existing->execute([$producto_id]);
        }
        
        if (!$existing->fetch()) {
            $stmt = $db->prepare("INSERT INTO stock (producto_id, variante_id, cantidad, stock_minimo) VALUES (?, ?, ?, 2)");
            $stmt->execute([$producto_id, $variante_id, $cantidad]);
            $message = 'Stock creado';
        }
    }
        }
    }
}

$stock = $db->query("
    SELECT s.*, p.nombre as producto_nombre, p.slug, pv.nombre_variante
    FROM stock s 
    JOIN productos p ON s.producto_id = p.id
    LEFT JOIN producto_variantes pv ON s.variante_id = pv.id
    WHERE p.activo = 1
    ORDER BY s.cantidad ASC
")->fetchAll();

$productos = $db->query("SELECT id, nombre FROM productos WHERE activo = 1 ORDER BY nombre")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Gestión de Stock</h4>
</div>

<?php if ($message): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?= $message ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-0">
        <form method="POST">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="update">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Producto</th>
                            <th>Variante</th>
                            <th>Stock Actual</th>
                            <th>Stock Mínimo</th>
                            <th>Entrega Inmediata</th>
                            <th>Días Fabricación</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stock as $item): ?>
                        <tr class="<?= $item['cantidad'] == 0 ? 'table-danger' : ($item['cantidad'] <= $item['stock_minimo'] ? 'table-warning' : '') ?>">
                            <td><strong><?= sanitize($item['producto_nombre']) ?></strong></td>
                            <td><?= sanitize($item['nombre_variante'] ?? '-') ?></td>
                            <td>
                                <input type="number" name="cantidad" value="<?= $item['cantidad'] ?>" min="0" 
                                       class="form-control form-control-sm" style="width: 80px;" form="form-<?= $item['id'] ?>">
                            </td>
                            <td>
                                <input type="number" name="stock_minimo" value="<?= $item['stock_minimo'] ?>" min="0"
                                       class="form-control form-control-sm" style="width: 80px;" form="form-<?= $item['id'] ?>">
                            </td>
                            <td>
                                <input type="hidden" name="disponible_entrega_inmediata" value="0" form="form-<?= $item['id'] ?>">
                                <input type="checkbox" name="disponible_entrega_inmediata" value="1" 
                                       <?= $item['disponible_entrega_inmediata'] ? 'checked' : '' ?>
                                       form="form-<?= $item['id'] ?>">
                            </td>
                            <td>
                                <input type="number" name="tiempo_fabricacion_dias" value="<?= $item['tiempo_fabricacion_dias'] ?>" min="0"
                                       class="form-control form-control-sm" style="width: 80px;" form="form-<?= $item['id'] ?>">
                            </td>
                            <td>
                                <?php if ($item['cantidad'] == 0): ?>
                                <span class="badge bg-danger">Sin stock</span>
                                <?php elseif ($item['cantidad'] <= $item['stock_minimo']): ?>
                                <span class="badge bg-warning">Stock bajo</span>
                                <?php else: ?>
                                <span class="badge bg-success">OK</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form id="form-<?= $item['id'] ?>" method="POST" class="d-inline">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="stock_id" value="<?= $item['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-primary" title="Guardar">
                                        <i class="fas fa-save"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
