<?php
/**
 * MetalMim API - Stock
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../includes/functions.php';

$producto_id = $_GET['producto_id'] ?? null;

if ($producto_id) {
    $stock = getStockProducto($producto_id);
    echo json_encode($stock ?: ['cantidad' => 0]);
    exit;
}

echo json_encode(['error' => 'Parámetro producto_id requerido']);
