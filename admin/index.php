<?php
require_once __DIR__ . '/../config/init.php';
require_once __DIR__ . '/../pages/account/functions.php';

if (!defined('ADMIN_ROUTER')) {
    define('ADMIN_ROUTER', true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verify_csrf_token($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang và thử lại.');
}

$page = $_GET['page'] ?? 'dashboard';
if (!is_string($page)) {
    $page = 'dashboard';
}

if ($page === 'product-options') {
    $section = $_GET['section'] ?? 'categories';
    $option_pages = ['categories', 'sizes', 'colors'];
    $page = is_string($section) && in_array($section, $option_pages, true)
        ? $section
        : 'categories';
}

$role = $_SESSION['customer_role'] ?? '';
if ($page !== 'login' && !isset($_SESSION['customer_id'])) {
    redirect(base_url('admin/?page=login'));
}
if ($page !== 'login' && !in_array($role, ['admin', 'warehouse_staff'])) {
    set_flash('error', 'Bạn không có quyền truy cập!');
    redirect(base_url());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'logout') {
    customer_logout();
    redirect(base_url('admin/index.php?page=login'));
}

$admin_only = ['staff'];
if (in_array($page, $admin_only) && $role !== 'admin') {
    set_flash('error', 'Chỉ Admin mới có quyền!');
    redirect(base_url('admin/'));
}

$routes = admin_routes();
if (!isset($routes[$page])) {
    http_response_code(404);
    $page = '404';
    $file = BASE_PATH . '/admin/pages/404/index.php';
} else {
    $file = resolve_route($page, 'admin');
}

if (!$file || !is_file($file)) {
    http_response_code(404);
    $page = '404';
    $file = BASE_PATH . '/admin/pages/404/index.php';
}

$action = dirname($file) . '/action.php';
if (is_file($action)) {
    require $action;
}

$uses_admin_layout = !in_array($page, ['login', 'api-get-variants'], true);
if ($page !== 'api-get-variants') {
    $flash = get_flash();
}
if ($uses_admin_layout) {
    require BASE_PATH . '/layouts/admin/header.php';
}
require $file;
if ($uses_admin_layout) {
    require BASE_PATH . '/layouts/admin/footer.php';
}