<?php
require_once __DIR__ . '/../../page-guard.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../../../pages/products/functions.php';
require_once __DIR__ . '/../colors/functions.php';
require_once __DIR__ . '/../sizes/functions.php';

$page_title = 'Quản lý Biến thể - ChiBestShop';
$product_id = (int)($_GET['product_id'] ?? 0);
$product = $product_id > 0 ? product_get_by_id($product_id) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $result = variant_create([
            'product_id' => (int)($_POST['product_id'] ?? 0),
            'size_id' => (int)($_POST['size_id'] ?? 0),
            'color_id' => (int)($_POST['color_id'] ?? 0),
            'sku' => clean($_POST['sku'] ?? ''),
            'price_adjust' => (float)($_POST['price_adjust'] ?? 0),
            'stock' => (int)($_POST['stock'] ?? 0),
        ]);
        set_flash($result['success'] ? 'success' : 'error', $result['message']);
        redirect(base_url('admin/?page=variants&product_id=' . (int)($_POST['product_id'] ?? 0)));
    }
    if ($action === 'update') {
        $result = variant_update((int)($_POST['variant_id'] ?? 0), [
            'sku' => clean($_POST['sku'] ?? ''),
            'price_adjust' => (float)($_POST['price_adjust'] ?? 0),
            'stock' => (int)($_POST['stock'] ?? 0),
        ]);
        set_flash($result['success'] ? 'success' : 'error', $result['message']);
        redirect(base_url('admin/?page=variants&product_id=' . $product_id));
    }
    if ($action === 'delete') {
        $result = variant_delete((int)($_POST['variant_id'] ?? 0));
        set_flash($result['success'] ? 'success' : 'error', $result['message']);
        redirect(base_url('admin/?page=variants&product_id=' . $product_id));
    }
}

$sizes = sizes_get_all();
$colors = colors_get_all();
$variants = $product_id > 0 ? variants_get_by_product($product_id) : [];
$all_products = $product_id === 0 ? products_get_all(100, 0) : [];
$variant_counts = admin_variant_counts($all_products);
