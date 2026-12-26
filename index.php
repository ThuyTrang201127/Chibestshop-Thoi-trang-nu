<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/pages/category/functions.php';
require_once __DIR__ . '/pages/account/functions.php';

if (!defined('PUBLIC_ROUTER')) {
    define('PUBLIC_ROUTER', true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verify_csrf_token($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang và thử lại.');
}

handle_public_request_actions();

$page = $_GET['page'] ?? 'home';
$file = is_string($page) ? resolve_route($page) : false;

if (!$file || !is_file($file)) {
    http_response_code(404);
    $page = '404';
    $file = BASE_PATH . '/pages/404/index.php';
}

$categories = categories_get_main();
$search_query = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
$action = dirname($file) . '/action.php';
if (is_file($action)) {
    require $action;
}

$cart_count = cart_get_total_items();
$is_logged_in = customer_is_logged_in();
$can_access_admin = $is_logged_in && customer_can_access_admin();
$wish_count = $is_logged_in ? wishlist_count_by_customer($_SESSION['customer_id']) : 0;
$flash = get_flash();

require BASE_PATH . '/layouts/public/header.php';
require $file;
require BASE_PATH . '/layouts/public/footer.php';