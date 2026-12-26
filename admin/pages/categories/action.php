<?php
require_once __DIR__ . '/../../page-guard.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../../../pages/category/functions.php';

$page_title = 'Quản lý Danh mục - ChiBestShop';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = $_POST['name'] ?? '';
    admin_save_category($action, [
        'name' => clean($name),
        'slug' => create_slug($name),
        'description' => clean($_POST['description'] ?? ''),
        'sort_order' => (int)($_POST['sort_order'] ?? 0),
        'id' => (int)($_POST['id'] ?? 0),
    ]);
    if (in_array($action, ['add', 'update', 'delete'], true)) {
        set_flash('success', $action === 'add' ? 'Đã thêm danh mục!' : ($action === 'update' ? 'Đã cập nhật!' : 'Đã xóa!'));
    }
    redirect(base_url('admin/?page=categories'));
}

$categories = categories_get_all();
$category_product_counts = category_get_product_counts(array_column($categories, 'id'));
