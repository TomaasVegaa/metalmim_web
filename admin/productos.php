<?php
/**
 * MetalMim Admin - CRUD Productos
 */
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $message = 'Error de validación (CSRF).';
        $messageType = 'danger';
    } else {
        if (isset($_POST['action']) && $_POST['action'] === 'delete') {
            $id = (int)$_POST['id'];
            $db->prepare("UPDATE productos SET activo = 0 WHERE id = ?")->execute([$id]);
            $message = 'Producto desactivado';
            $messageType = 'success';
        } else {
            $id = $_POST['id'] ?? null;
            $nombre = trim($_POST['nombre']);
            $categoria_id = (int)$_POST['categoria_id'];
            $descripcion_corta = trim($_POST['descripcion_corta']);
            $descripcion_larga = trim($_POST['descripcion_larga']);
            $precio_minorista = (float)$_POST['precio_minorista'];
            $precio_mayorista = (float)$_POST['precio_mayorista'];
            $dimensiones = trim($_POST['dimensiones']);
            $material = trim($_POST['material']);
            $colores_disponibles = trim($_POST['colores_disponibles']);
            $destacado = isset($_POST['destacado']) ? 1 : 0;
            $slug = slugify($nombre);
            
            if ($id) {
                $stmt = $db->prepare("UPDATE productos SET categoria_id=?, nombre=?, slug=?, descripcion_corta=?, descripcion_larga=?, precio_minorista=?, precio_mayorista=?, dimensiones=?, material=?, colores_disponibles=?, destacado=?, updated_at=NOW() WHERE id=?");
                $stmt->execute([$categoria_id, $nombre, $slug, $descripcion_corta, $descripcion_larga, $precio_minorista, $precio_mayorista, $dimensiones, $material, $colores_disponibles, $destacado, $id]);
                $message = 'Producto actualizado';
            } else {
                $stmt = $db->prepare("INSERT INTO productos (categoria_id, nombre, slug, descripcion_corta, descripcion_larga, precio_minorista, precio_mayorista, dimensiones, material, colores_disponibles, destacado) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
                $stmt->execute([$categoria_id, $nombre, $slug, $descripcion_corta, $descripcion_larga, $precio_minorista, $precio_mayorista, $dimensiones, $material, $colores_disponibles, $destacado]);
                
                $newId = $db->lastInsertId();
                $db->prepare("INSERT INTO stock (producto_id, cantidad, stock_minimo) VALUES (?, 0, 2)")->execute([$newId]);
                
                $message = 'Producto creado';
            }
            $messageType = 'success';
        }
    }
}

// Editar producto
$editProducto = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editProducto = $stmt->fetch();
}

$categorias = getCategorias();
$productos = $db->query("SELECT p.*, c.nombre as categoria_nombre FROM productos p JOIN categorias c ON p.categoria_id = c.id ORDER BY p.created_at DESC")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Productos</h4>
    <button class="btn btn-primary btn-sm" onclick="toggleForm()">
        <i class="fas fa-plus me-1"></i> Nuevo Producto
    </button>
</div>

<?php if ($message): ?>
<div class="alert alert-<?= $messageType ?> alert-dismissible fade show">
    <?= $message ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Formulario -->
<div class="card mb-4 <?= $editProducto ? '' : 'd-none' ?>" id="productoForm">
    <div class="card-header">
        <h6 class="mb-0 fw-bold"><?= $editProducto ? 'Editar Producto' : 'Nuevo Producto' ?></h6>
    </div>
    <div class="card-body">
        <form method="POST">
            <?= csrfField() ?>
            <?php if ($editProducto): ?>
            <input type="hidden" name="id" value="<?= $editProducto['id'] ?>">
            <?php endif; ?>
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nombre *</label>
                    <input type="text" class="form-control" name="nombre" required 
                           value="<?= sanitize($editProducto['nombre'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Categoría *</label>
                    <select class="form-select" name="categoria_id" required>
                        <option value="">Seleccionar...</option>
                        <?php foreach ($categorias as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($editProducto['categoria_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                            <?= sanitize($cat['nombre']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Precio Minorista *</label>
                    <input type="number" class="form-control" name="precio_minorista" required step="0.01"
                           value="<?= $editProducto['precio_minorista'] ?? '' ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Precio Mayorista *</label>
                    <input type="number" class="form-control" name="precio_mayorista" required step="0.01"
                           value="<?= $editProducto['precio_mayorista'] ?? '' ?>">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Descripción Corta</label>
                    <input type="text" class="form-control" name="descripcion_corta" maxlength="300"
                           value="<?= sanitize($editProducto['descripcion_corta'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Descripción Larga</label>
                    <textarea class="form-control" name="descripcion_larga" rows="3"><?= sanitize($editProducto['descripcion_larga'] ?? '') ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Dimensiones</label>
                    <input type="text" class="form-control" name="dimensiones" placeholder="ej: 80 x 80 x 75 cm"
                           value="<?= sanitize($editProducto['dimensiones'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Material</label>
                    <input type="text" class="form-control" name="material"
                           value="<?= sanitize($editProducto['material'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Colores Disponibles</label>
                    <input type="text" class="form-control" name="colores_disponibles"
                           value="<?= sanitize($editProducto['colores_disponibles'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="destacado" id="destacado" <?= ($editProducto['destacado'] ?? 0) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="destacado">Producto destacado</label>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> <?= $editProducto ? 'Actualizar' : 'Crear' ?>
                </button>
                <a href="productos.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Productos -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>P. Minorista</th>
                        <th>P. Mayorista</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $p): ?>
                    <tr class="<?= !$p['activo'] ? 'table-secondary' : '' ?>">
                        <td><?= $p['id'] ?></td>
                        <td>
                            <strong><?= sanitize($p['nombre']) ?></strong>
                            <?php if ($p['destacado']): ?>
                            <span class="badge bg-warning ms-1">Destacado</span>
                            <?php endif; ?>
                        </td>
                        <td><?= sanitize($p['categoria_nombre']) ?></td>
                        <td><?= formatPrice($p['precio_minorista']) ?></td>
                        <td><?= formatPrice($p['precio_mayorista']) ?></td>
                        <td>
                            <?php if ($p['activo']): ?>
                            <span class="badge bg-success">Activo</span>
                            <?php else: ?>
                            <span class="badge bg-secondary">Inactivo</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?edit=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="imagenes.php?producto_id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-info" title="Imágenes">
                                <i class="fas fa-images"></i>
                            </a>
                            <form method="POST" class="d-inline" onsubmit="return confirm('¿Desactivar este producto?')">
                                <?= csrfField() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Desactivar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function toggleForm() {
    document.getElementById('productoForm').classList.toggle('d-none');
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
