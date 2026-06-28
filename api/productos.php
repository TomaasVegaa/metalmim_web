<?php
/**
 * MetalMim API - Productos Públicos
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../includes/functions.php';

$id = $_GET['id'] ?? null;
$slug = $_GET['slug'] ?? null;
$categoria = $_GET['categoria'] ?? null;
$search = $_GET['q'] ?? null;

if ($id) {
    $producto = getProductoById($id);
    if (!$producto) {
        http_response_code(404);
        echo json_encode(['error' => 'Producto no encontrado']);
        exit;
    }
    $producto['imagenes'] = getImagenesProducto($producto['id']);
    $producto['variantes'] = getVariantesProducto($producto['id']);
    $producto['stock'] = getStockProducto($producto['id']);
    echo json_encode($producto);
    exit;
}

if ($slug) {
    $producto = getProductoBySlug($slug);
    if (!$producto) {
        http_response_code(404);
        echo json_encode(['error' => 'Producto no encontrado']);
        exit;
    }
    $producto['imagenes'] = getImagenesProducto($producto['id']);
    $producto['variantes'] = getVariantesProducto($producto['id']);
    $producto['stock'] = getStockProducto($producto['id']);
    echo json_encode($producto);
    exit;
}

$filters = [];
if ($categoria) $filters['categoria_id'] = $categoria;
if ($search) $filters['busqueda'] = $search;

$productos = getProductos($filters);
foreach ($productos as &$p) {
    $p['imagenes'] = getImagenesProducto($p['id']);
    $p['stock'] = getStockProducto($p['id']);
}
echo json_encode($productos);
