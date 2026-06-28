<?php
/**
 * MetalMim - Funciones Auxiliares
 */

require_once __DIR__ . '/db.php';

/**
 * Sanitizar input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Generar slug desde string
 */
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    return strtolower($text);
}

/**
 * Formatear precio en pesos argentinos
 */
function formatPrice($price) {
    return '$' . number_format($price, 0, ',', '.');
}

/**
 * Obtener categorías activas
 */
function getCategorias() {
    global $db;
    $stmt = $db->query("SELECT * FROM categorias WHERE activo = 1 ORDER BY orden ASC");
    return $stmt->fetchAll();
}

/**
 * Obtener productos destacados
 */
function getProductosDestacados($limit = 4) {
    global $db;
    $stmt = $db->prepare("SELECT p.*, c.nombre as categoria_nombre 
                          FROM productos p 
                          JOIN categorias c ON p.categoria_id = c.id 
                          WHERE p.activo = 1 AND p.destacado = 1 
                          ORDER BY p.created_at DESC 
                          LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

/**
 * Obtener producto por slug
 */
function getProductoBySlug($slug) {
    global $db;
    $stmt = $db->prepare("SELECT p.*, c.nombre as categoria_nombre 
                          FROM productos p 
                          JOIN categorias c ON p.categoria_id = c.id 
                          WHERE p.slug = ? AND p.activo = 1");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

/**
 * Obtener producto por ID
 */
function getProductoById($id) {
    global $db;
    $stmt = $db->prepare("SELECT p.*, c.nombre as categoria_nombre 
                          FROM productos p 
                          JOIN categorias c ON p.categoria_id = c.id 
                          WHERE p.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Obtener imágenes de un producto
 */
function getImagenesProducto($producto_id) {
    global $db;
    $stmt = $db->prepare("SELECT * FROM producto_imagenes WHERE producto_id = ? ORDER BY es_principal DESC, orden ASC");
    $stmt->execute([$producto_id]);
    return $stmt->fetchAll();
}

/**
 * Obtener variantes de un producto
 */
function getVariantesProducto($producto_id) {
    global $db;
    $stmt = $db->prepare("SELECT * FROM producto_variantes WHERE producto_id = ? AND activo = 1");
    $stmt->execute([$producto_id]);
    return $stmt->fetchAll();
}

/**
 * Obtener stock de un producto
 */
function getStockProducto($producto_id, $variante_id = null) {
    global $db;
    if ($variante_id) {
        $stmt = $db->prepare("SELECT * FROM stock WHERE producto_id = ? AND variante_id = ?");
        $stmt->execute([$producto_id, $variante_id]);
    } else {
        $stmt = $db->prepare("SELECT * FROM stock WHERE producto_id = ? AND variante_id IS NULL");
        $stmt->execute([$producto_id]);
    }
    return $stmt->fetch();
}

/**
 * Obtener productos con filtros
 */
function getProductos($filters = []) {
    global $db;
    $where = ["p.activo = 1"];
    $params = [];
    
    if (!empty($filters['categoria_id'])) {
        $where[] = "p.categoria_id = ?";
        $params[] = $filters['categoria_id'];
    }
    
    if (!empty($filters['busqueda'])) {
        $where[] = "(p.nombre LIKE ? OR p.descripcion_corta LIKE ?)";
        $params[] = "%" . $filters['busqueda'] . "%";
        $params[] = "%" . $filters['busqueda'] . "%";
    }
    
    $whereClause = implode(' AND ', $where);
    $sql = "SELECT p.*, c.nombre as categoria_nombre 
            FROM productos p 
            JOIN categorias c ON p.categoria_id = c.id 
            WHERE {$whereClause} 
            ORDER BY p.destacado DESC, p.created_at DESC";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Registrar consulta WhatsApp
 */
function registrarConsultaWhatsApp($producto_id, $variante_id, $tipo_precio, $mensaje) {
    global $db;
    $stmt = $db->prepare("INSERT INTO consultas_whatsapp (producto_id, variante_id, tipo_precio, mensaje, ip) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$producto_id, $variante_id, $tipo_precio, $mensaje, $_SERVER['REMOTE_ADDR'] ?? '']);
}

/**
 * Redireccionar
 */
function redirect($url) {
    header("Location: " . SITE_URL . "/" . $url);
    exit;
}

/**
 * Verificar si está logueado como admin
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Requerir autenticación admin
 */
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        redirect('admin/login.php');
    }
}

/**
 * CSRF Token
 */
function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

function verifyCsrf() {
    return isset($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token']);
}
