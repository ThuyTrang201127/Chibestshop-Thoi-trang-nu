<?php
require_once __DIR__ . '/../../page-guard.php';
require_once __DIR__ . '/functions.php';
$page_title = 'Quản lý Màu sắc - ChiBestShop';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        color_create([
            'name' => clean($_POST['name'] ?? ''),
            'hex_code' => clean($_POST['hex_code'] ?? ''),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
        ]);
        set_flash('success', 'Đã thêm màu!');
    } elseif ($action === 'update') {
        color_update((int)($_POST['id'] ?? 0), [
            'name' => clean($_POST['name'] ?? ''),
            'hex_code' => clean($_POST['hex_code'] ?? ''),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
        ]);
        set_flash('success', 'Đã cập nhật!');
    } elseif ($action === 'delete') {
        color_delete((int)($_POST['id'] ?? 0));
        set_flash('success', 'Đã xóa!');
    }
    redirect(base_url('admin/?page=colors'));
}

$colors = colors_get_all();
