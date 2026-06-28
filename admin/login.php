<?php
/**
 * MetalMim Admin - Login
 */
require_once __DIR__ . '/../includes/functions.php';

if (isAdminLoggedIn()) {
    redirect('admin/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $error = 'Error de validación (CSRF). Intenta nuevamente.';
    } else {
        $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $stmt = $db->prepare("SELECT * FROM admin_users WHERE usuario = ? AND activo = 1");
    $stmt->execute([$usuario]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['nombre'];
        redirect('admin/index.php');
    } else {
        $error = 'Usuario o contraseña incorrectos';
    }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        body { background: var(--color-cream); display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-card { background: white; border-radius: 16px; box-shadow: 0 8px 32px rgba(0,0,0,0.1); padding: 3rem; width: 100%; max-width: 420px; }
        .login-brand { font-size: 2rem; font-weight: 800; color: var(--color-primary-dark); text-align: center; margin-bottom: 0.5rem; }
        .login-brand span { color: var(--color-gold); }
        .login-subtitle { text-align: center; color: var(--color-gray); margin-bottom: 2rem; }
        .form-floating label { color: var(--color-gray); }
        .btn-login { background: var(--color-primary); border: none; padding: 0.8rem; border-radius: 50px; font-weight: 600; }
        .btn-login:hover { background: var(--color-primary-dark); }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-brand">Metal<span>Mim</span></div>
        <p class="login-subtitle">Panel de Administración</p>
        
        <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <?= csrfField() ?>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Usuario" required>
                <label for="usuario">Usuario</label>
            </div>
            <div class="form-floating mb-4">
                <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña" required>
                <label for="password">Contraseña</label>
            </div>
            <button type="submit" class="btn btn-login btn-primary-custom w-100">Ingresar</button>
        </form>
        
        <div class="text-center mt-4">
            <a href="../index.php" style="color: var(--color-gray); font-size: 0.9rem;">
                <i class="fas fa-arrow-left me-1"></i> Volver a la web
            </a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
