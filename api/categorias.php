<?php
/**
 * MetalMim API - Categorías
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../includes/functions.php';

echo json_encode(getCategorias());
