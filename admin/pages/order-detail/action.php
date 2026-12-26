<?php
require_once __DIR__ . '/../../page-guard.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../../../pages/checkout/functions.php';

$page_title = 'Chi tiết Đơn hàng - ChiBestShop';
// ID đơn được truyền qua query string, ví dụ admin/?page=order-detail&id=10.
$order_id = (int)($_GET['id'] ?? 0);
// Tải thông tin đơn theo ID; nếu không tồn tại thì báo lỗi và quay về danh sách.
$order = admin_order_detail($order_id);
if (!$order) {
    set_flash('error', 'Không tìm thấy đơn hàng!');
    redirect(base_url('admin/?page=orders'));
}

// Form POST gửi trạng thái mới; cập nhật xong chuyển hướng để tải lại đơn vừa sửa.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    order_update_status($order_id, clean($_POST['status'] ?? ''));
    set_flash('success', 'Đã cập nhật trạng thái!');
    redirect(base_url('admin/?page=order-detail&id=' . $order_id));
}

// Nạp các dòng sản phẩm của đơn và nhãn trạng thái để giao diện dựng bảng chọn.
$order_items = order_get_items($order_id);
$all_statuses = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'processing' => 'Đang xử lý',
    'shipping' => 'Đang giao',
    'delivered' => 'Đã giao',
    'cancelled' => 'Đã hủy',
];
