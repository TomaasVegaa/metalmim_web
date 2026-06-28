<?php
/**
 * MetalMim - Configuración General
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'metalmim');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'MetalMim');
define('SITE_URL', 'http://localhost/metalmim_web');
define('SITE_DESC', 'Fábrica de muebles de mimbre artesanales en Tucumán');

define('WHATSAPP_NUMBER', '5493814667390');
define('WHATSAPP_DEFAULT_MSG', 'Hola, me comunico desde la web de MetalMim.');

define('UPLOAD_DIR', $_SERVER['DOCUMENT_ROOT'] . '/metalmim_web/img/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);

date_default_timezone_set('America/Argentina/Tucuman');
session_start();
