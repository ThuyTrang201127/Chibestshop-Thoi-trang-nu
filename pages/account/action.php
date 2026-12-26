<?php
require_once __DIR__ . '/../page-guard.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../checkout/functions.php';

require_login();

$customer_id = $_SESSION['customer_id'];
$show_wishlist = isset($_GET['wish']);
$customer = customer_get_by_id($customer_id);
$orders = orders_get_user($customer_id);

if (isset($_GET['wish']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wish_action'])) {
    $is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    $result = ['success' => false, 'message' => 'Thao tác yêu thích không hợp lệ!'];

    if ($_POST['wish_action'] === 'remove') {
        $product_id = (int)($_POST['product_id'] ?? 0);
        if ($product_id > 0) {
            $removed = wishlist_remove($customer_id, $product_id);
            $result = $removed
                ? ['success' => true, 'message' => 'Đã xóa khỏi yêu thích!']
                : ['success' => false, 'message' => 'Không tìm thấy sản phẩm trong danh sách yêu thích!'];
        } else {
            $result['message'] = 'Sản phẩm không hợp lệ!';
        }
    } elseif ($_POST['wish_action'] === 'clear') {
        wishlist_clear($customer_id);
        $result = ['success' => true, 'message' => 'Đã xóa tất cả!'];
    }

    if ($is_ajax) {
        header('Content-Type: application/json; charset=utf-8');
        $result['wishlist_count'] = (int)wishlist_count_by_customer($customer_id);
        echo json_encode($result, JSON_UNESCAPED_UNICODE);
        exit;
    }

    set_flash($result['success'] ? 'success' : 'error', $result['message']);
    redirect(base_url('index.php?page=account&wish=1'));
}

$view_order = null;
if (!empty($_GET['order'])) {
    $view_order = order_get_by_code($_GET['order']);
    if ($view_order) {
        $order_items = order_get_items($view_order['id']);
    }
}
$wish_items = $show_wishlist ? wishlist_get_by_customer($customer_id) : [];
$wishlist_count = wishlist_count_by_customer($customer_id);
$page_title = 'Tài khoản của tôi - ChiBestShop';
