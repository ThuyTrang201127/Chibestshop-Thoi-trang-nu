<?php
define('SITE_NAME', 'ChiBestShop');
define('SITE_TAGLINE', 'Thời Trang Nữ - ChiBest Original');
$script_directory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
if (basename($script_directory) === 'admin') {
    $script_directory = dirname($script_directory);
}
$site_path = $script_directory === '/' || $script_directory === '.' ? '' : rtrim($script_directory, '/');
$site_scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$site_host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('SITE_URL', $site_scheme . '://' . $site_host . $site_path);
define('ADMIN_URL', SITE_URL . '/admin');

define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . '/uploads');
define('UPLOAD_URL', SITE_URL . '/uploads');

define('PRODUCTS_PER_PAGE', 12);
define('HASH_ALGO', PASSWORD_BCRYPT);
define('HASH_COST', 10);

date_default_timezone_set('Asia/Ho_Chi_Minh');

define('DEBUG_MODE', true);
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}