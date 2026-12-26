<?php
require_once __DIR__ . '/../../page-guard.php';
require_once __DIR__ . '/../../../pages/products/functions.php';
require_once __DIR__ . '/../../../pages/category/functions.php';
$is_product_form = ($_GET['page'] ?? '') === 'product-form';
$page_title = $is_product_form
    ? 'Quản lý sản phẩm - ChiBestShop'
    : 'Quản lý Sản phẩm - ChiBestShop';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $product_id = (int)($_POST['product_id'] ?? 0);
    if ($product_id > 0) {
        product_delete($product_id);
        set_flash('success', 'Đã xóa sản phẩm!');
    } else {
        set_flash('error', 'Sản phẩm không hợp lệ!');
    }
    redirect(base_url('admin/?page=products'));
}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && (($_POST['action'] ?? '') === 'save' || $is_product_form)
) {
    $id = (int)($_GET['id'] ?? 0);
    $product = $id > 0 ? product_get_by_id($id) : null;
    $name = clean($_POST['name'] ?? '');
    $data = [
        'name' => $name,
        'slug' => create_slug($name),
        'description' => clean($_POST['description'] ?? ''),
        'short_description' => clean($_POST['short_description'] ?? ''),
        'price' => (float)($_POST['price'] ?? 0),
        'sale_price' => !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null,
        'category_id' => (int)($_POST['category_id'] ?? 0),
        'sku' => clean($_POST['sku'] ?? ''),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'is_new' => isset($_POST['is_new']) ? 1 : 0,
        'is_sale' => isset($_POST['is_sale']) ? 1 : 0,
    ];

    $image = $product['image'] ?? 'placeholder.png';
    if (!empty($_FILES['image']['name'])) {
        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = create_slug($name) . '.' . $extension;
        move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_PATH . '/products/' . $image);
    }
    $data['image'] = $image;

    if ($id > 0) {
        product_update($id, $data);
        set_flash('success', 'Đã cập nhật sản phẩm!');
    } else {
        $new_id = product_create($data);
        set_flash('success', 'Đã thêm sản phẩm mới!');
        redirect(base_url('admin/?page=product-form&id=' . $new_id));
    }
    redirect(base_url('admin/?page=products'));
}

$id = $is_product_form ? (int)($_GET['id'] ?? 0) : 0;
$product = $id > 0 ? product_get_by_id($id) : null;
$categories = $is_product_form ? categories_get_all() : [];

if (!$is_product_form) {
    $page = max(1, (int)($_GET['p'] ?? 1));
    $limit = 20;
    $offset = ($page - 1) * $limit;
    $products = products_get_all($limit, $offset);
    $total_pages = ceil(products_count() / $limit);
}
