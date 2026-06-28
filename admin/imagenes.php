<?php
/**
 * MetalMim Admin - Gestión de Imágenes
 */
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$message = '';
$producto_id = $_GET['producto_id'] ?? null;

// Subir imagen
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $message = 'Error de validación CSRF.';
    } else {
        $action = $_POST['action'] ?? '';
    
    if ($action === 'upload' && isset($_FILES['imagen'])) {
        $pid = (int)$_POST['producto_id'];
        $file = $_FILES['imagen'];
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($ext, $allowed) && $file['size'] <= MAX_FILE_SIZE) {
                $filename = 'producto-' . $pid . '-' . time() . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
                $dest = dirname(__DIR__, 2) . '/img/productos/' . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $es_principal = isset($_POST['es_principal']) ? 1 : 0;
                    
                    if ($es_principal) {
                        $db->prepare("UPDATE producto_imagenes SET es_principal = 0 WHERE producto_id = ?")->execute([$pid]);
                    }
                    
                    $stmt = $db->prepare("INSERT INTO producto_imagenes (producto_id, imagen_url, alt_text, es_principal, orden) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$pid, 'img/productos/' . $filename, $_POST['alt_text'] ?? '', $es_principal, 0]);
                    $message = 'Imagen subida correctamente';
                }
            } else {
                $message = 'Archivo no permitido o muy grande';
            }
        }
    }
    
    if ($action === 'delete') {
        $img_id = (int)$_POST['img_id'];
        $stmt = $db->prepare("SELECT imagen_url FROM producto_imagenes WHERE id = ?");
        $stmt->execute([$img_id]);
        $img = $stmt->fetch();
        
        if ($img) {
            $filepath = dirname(__DIR__, 2) . '/' . $img['imagen_url'];
            if (file_exists($filepath)) unlink($filepath);
            $db->prepare("DELETE FROM producto_imagenes WHERE id = ?")->execute([$img_id]);
            $message = 'Imagen eliminada';
        }
    }
    
    if ($action === 'set_principal') {
        $img_id = (int)$_POST['img_id'];
        $pid = (int)$_POST['producto_id'];
        $db->prepare("UPDATE producto_imagenes SET es_principal = 0 WHERE producto_id = ?")->execute([$pid]);
        $db->prepare("UPDATE producto_imagenes SET es_principal = 1 WHERE id = ?")->execute([$img_id]);
        $message = 'Imagen principal actualizada';
    }
        }
    }
}

$imagenes = [];
if ($producto_id) {
    $stmt = $db->prepare("SELECT * FROM producto_imagenes WHERE producto_id = ? ORDER BY es_principal DESC, orden ASC");
    $stmt->execute([$producto_id]);
    $imagenes = $stmt->fetchAll();
}

$producto = null;
if ($producto_id) {
    $stmt = $db->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$producto_id]);
    $producto = $stmt->fetch();
}

$productos = $db->query("SELECT id, nombre FROM productos WHERE activo = 1 ORDER BY nombre")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Gestión de Imágenes</h4>
</div>

<?php if ($message): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?= $message ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Selector de Producto -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Seleccionar Producto</label>
                <select class="form-select" name="producto_id" onchange="this.form.submit()">
                    <option value="">Todos los productos</option>
                    <?php foreach ($productos as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= $producto_id == $p['id'] ? 'selected' : '' ?>>
                        <?= sanitize($p['nombre']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>
</div>

<?php if ($producto_id && $producto): ?>
<!-- Upload Form -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">Subir imagen a: <?= sanitize($producto['nombre']) ?></h6>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="upload">
            <input type="hidden" name="producto_id" value="<?= $producto_id ?>">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Archivo de imagen</label>
                    <input type="file" class="form-control" name="imagen" accept="image/*" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Texto alternativo</label>
                    <input type="text" class="form-control" name="alt_text" placeholder="Descripción de la imagen">
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="es_principal" id="es_principal">
                        <label class="form-check-label" for="es_principal">Principal</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-upload me-1"></i> Subir
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Imágenes existentes -->
<div class="row g-3">
    <?php foreach ($imagenes as $img): ?>
    <div class="col-md-3">
        <div class="card <?= $img['es_principal'] ? 'border-primary' : '' ?>">
            <img src="../<?= $img['imagen_url'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?= sanitize($img['alt_text']) ?>">
            <div class="card-body p-2">
                <small class="text-muted d-block mb-1"><?= sanitize($img['alt_text'] ?: 'Sin descripción') ?></small>
                <?php if ($img['es_principal']): ?>
                <span class="badge bg-primary mb-1">Principal</span>
                <?php endif; ?>
                <div class="d-flex gap-1">
                    <?php if (!$img['es_principal']): ?>
                    <form method="POST" class="d-inline">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="set_principal">
                        <input type="hidden" name="img_id" value="<?= $img['id'] ?>">
                        <input type="hidden" name="producto_id" value="<?= $producto_id ?>">
                        <button type="submit" class="btn btn-sm btn-outline-primary" title="Hacer principal">
                            <i class="fas fa-star"></i>
                        </button>
                    </form>
                    <?php endif; ?>
                    <form method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar imagen?')">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="img_id" value="<?= $img['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
