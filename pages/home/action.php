<?php
require_once __DIR__ . '/../page-guard.php';
require_once __DIR__ . '/../products/functions.php';

$page_title = 'ChiBestShop - Thời Trang Nữ ChiBest Original';
$page_description = 'Shop thời trang nữ uy tín với đa dạng mẫu mã';
$featured_products = products_get_all(8, 0, ['is_featured' => true]);
$new_products = products_get_all(8, 0, ['is_new' => true]);
$sale_products = products_get_all(8, 0, ['is_sale' => true]);
$category_icons = [
    'dam' => 'fa-person-dress',
    'ao' => 'fa-shirt',
    'quan' => 'fa-person',
    'chan-vay' => 'fa-layer-group',
    'phu-kien' => 'fa-bag-shopping',
];
$default_icon = 'fa-tag';
