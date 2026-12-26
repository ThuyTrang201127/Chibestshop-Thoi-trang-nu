<?php
require_once __DIR__ . '/../../page-guard.php';
require_once __DIR__ . '/functions.php';
$page_title = 'Kho hàng - ChiBestShop';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'stock_in') {
        $result = stock_manual_stock_in(
            (int)($_POST['variant_id'] ?? 0),
            (int)($_POST['quantity'] ?? 0),
            clean($_POST['note'] ?? '')
        );
        set_flash($result['success'] ? 'success' : 'error', $result['message']);
        redirect(base_url('admin/?page=warehouse'));
    }
}

$inventory_summary = stock_get_inventory_summary();
$recent_movements = stock_movements_get_all(20, 0);
$total_inventory_stock = array_sum(array_column($inventory_summary, 'total_stock'));
$low_stock_products_count = count(array_filter($inventory_summary, static function ($product) {
    return $product['total_stock'] < 20;
}));
$out_of_stock_products_count = count(array_filter($inventory_summary, static function ($product) {
    return $product['total_stock'] == 0;
}));
