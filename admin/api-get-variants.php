<?php
require_once __DIR__ . '/../config/init.php';
require_once __DIR__ . '/../pages/products/functions.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['customer_id']) || !in_array($_SESSION['customer_role'] ?? '', ['admin', 'warehouse_staff'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

$product_id = (int)($_GET['product_id'] ?? 0);
$variants = variants_get_by_product($product_id);

echo json_encode($variants, JSON_UNESCAPED_UNICODE);