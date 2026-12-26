<?php
require_once __DIR__ . '/../../page-guard.php';
require_once __DIR__ . '/functions.php';
$page_title = 'Quản lý Kích cỡ - ChiBestShop';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        size_create([
            'name' => clean($_POST['name'] ?? ''),
            'label' => clean($_POST['label'] ?? ''),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
        ]);
        set_flash('success', 'Đã thêm size!');
    } elseif ($action === 'update') {
        size_update((int)($_POST['id'] ?? 0), [
            'name' => clean($_POST['name'] ?? ''),
            'label' => clean($_POST['label'] ?? ''),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
        ]);
        set_flash('success', 'Đã cập nhật!');
    } elseif ($action === 'delete') {
        size_delete((int)($_POST['id'] ?? 0));
        set_flash('success', 'Đã xóa!');
    }
    redirect(base_url('admin/?page=sizes'));
}

$sizes = sizes_get_all();
