<?php
/**
 * MetalMim Admin - CRUD Categorías
 */
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $message = 'Error de validación (CSRF).';
    } else {
        if (isset($_POST['action']) && $_POST['action'] === 'delete') {
            $db->prepare("UPDATE categorias SET activo = 0 WHERE id = ?")->execute([(int)$_POST['id']]);
            $message = 'Categoría desactivada';
        } else {
            $id = $_POST['id'] ?? null;
            $nombre = trim($_POST['nombre']);
            $slug = slugify($nombre);
            $descripcion = trim($_POST['descripcion']);
            $orden = (int)$_POST['orden'];
            
            if ($id) {
                $stmt = $db->prepare("UPDATE categorias SET nombre=?, slug=?, descripcion=?, orden=? WHERE id=?");
                $stmt->execute([$nombre, $slug, $descripcion, $orden, $id]);
                $message = 'Categoría actualizada';
            } else {
                $stmt = $db->prepare("INSERT INTO categorias (nombre, slug, descripcion, orden) VALUES (?,?,?,?)");
                $stmt->execute([$nombre, $slug, $descripcion, $orden]);
                $message = 'Categoría creada';
            }
        }
    }
}

$editCat = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM categorias WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editCat = $stmt->fetch();
}

$categorias = $db->query("SELECT * FROM categorias ORDER BY orden ASC")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Categorías</h4>
    <button class="btn btn-primary btn-sm" onclick="document.getElementById('catForm').classList.toggle('d-none')">
        <i class="fas fa-plus me-1"></i> Nueva Categoría
    </button>
</div>

<?php if ($message): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?= $message ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card mb-4 <?= $editCat ? '' : 'd-none' ?>" id="catForm">
    <div class="card-body">
        <form method="POST" class="row g-3 align-items-end">
            <?= csrfField() ?>
            <?php if ($editCat): ?>
            <input type="hidden" name="id" value="<?= $editCat['id'] ?>">
            <?php endif; ?>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Nombre *</label>
                <input type="text" class="form-control" name="nombre" required value="<?= sanitize($editCat['nombre'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Descripción</label>
                <input type="text" class="form-control" name="descripcion" value="<?= sanitize($editCat['descripcion'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Orden</label>
                <input type="number" class="form-control" name="orden" value="<?= $editCat['orden'] ?? 0 ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-save me-1"></i> <?= $editCat ? 'Actualizar' : 'Crear' ?>
                </button>
                <a href="categorias.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Orden</th>
                    <th>Nombre</th>
                    <th>Slug</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categorias as $cat): ?>
                <tr class="<?= !$cat['activo'] ? 'table-secondary' : '' ?>">
                    <td><?= $cat['orden'] ?></td>
                    <td><strong><?= sanitize($cat['nombre']) ?></strong></td>
                    <td><code><?= $cat['slug'] ?></code></td>
                    <td><?= sanitize($cat['descripcion']) ?></td>
                    <td>
                        <span class="badge <?= $cat['activo'] ? 'bg-success' : 'bg-secondary' ?>">
                            <?= $cat['activo'] ? 'Activa' : 'Inactiva' ?>
                        </span>
                    </td>
                    <td>
                        <a href="?edit=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                        <form method="POST" class="d-inline" onsubmit="return confirm('¿Desactivar?')">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
