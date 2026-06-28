<?php
/**
 * MetalMim - Helpers de WhatsApp
 */

require_once __DIR__ . '/config.php';

/**
 * Generar URL de WhatsApp con mensaje pre-configurado
 */
function whatsappUrl($mensaje, $numero = null) {
    $numero = $numero ?: WHATSAPP_NUMBER;
    $mensaje = urlencode($mensaje);
    return "https://wa.me/{$numero}?text={$mensaje}";
}

/**
 * Generar mensaje de consulta para un producto
 */
function whatsappProductoMensaje($producto, $variante = null, $tipo_precio = 'minorista') {
    $nombre = $producto['nombre'];
    
    if ($variante) {
        $nombre .= " - " . $variante['nombre_variante'];
    }
    
    $precio = $tipo_precio === 'mayorista' 
        ? formatPrice($producto['precio_mayorista']) . " (mayorista)" 
        : formatPrice($producto['precio_minorista']) . " (minorista)";
    
    return "Hola, me interesa el {$nombre} con precio {$precio}. ¿Tienen stock disponible?";
}

/**
 * URL de WhatsApp para un producto específico
 */
function whatsappProductoUrl($producto, $variante = null, $tipo_precio = 'minorista') {
    $mensaje = whatsappProductoMensaje($producto, $variante, $tipo_precio);
    return whatsappUrl($mensaje);
}
