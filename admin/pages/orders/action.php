<?php
require_once __DIR__ . '/../../page-guard.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../../../pages/checkout/functions.php';

$page_title = 'Quản lý Đơn hàng - ChiBestShop';
// POST cập nhật nhanh trạng thái; danh sách cho phép được kiểm tra trước khi ghi database.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['action'] ?? '', ['update_status', 'update_order_status'], true)) {
    $valid_statuses = ['pending', 'confirmed', 'processing', 'shipping', 'delivered', 'cancelled'];
    $order_id = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($order_id > 0 && is_string($status) && in_array($status, $valid_statuses, true)) {
        order_update_status($order_id, $status);
        set_flash('success', 'Đã cập nhật trạng thái đơn hàng!');
    } else {
        set_flash('error', 'Thông tin cập nhật đơn hàng không hợp lệ!');
    }

    // Giữ nguyên tab đang xem sau khi xử lý POST rồi chuyển hướng về danh sách.
    $view = ($_POST['view'] ?? '') === 'history' ? 'history' : 'active';
    redirect(base_url('admin/?page=orders&view=' . $view));
}

// Chuẩn hóa tab: đơn chưa kết thúc nằm ở active, đơn đã giao/hủy nằm ở history.
$view = ($_GET['view'] ?? '') === 'history' ? 'history' : 'active';
$active_statuses = ['pending', 'confirmed', 'processing', 'shipping'];
$history_statuses = ['delivered', 'cancelled'];
$visible_statuses = $view === 'history' ? $history_statuses : $active_statuses;
$order_statuses = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'processing' => 'Đang xử lý',
    'shipping' => 'Đang giao',
    'delivered' => 'Đã giao',
    'cancelled' => 'Đã hủy',
];
$order_status_counts = [];
$counts = admin_order_status_counts();
// Bổ sung số 0 cho trạng thái chưa có đơn, rồi tính tổng theo từng nhóm tab.
foreach ($order_statuses as $status => $label) {
    $order_status_counts[$status] = $counts['statuses'][$status] ?? 0;
}
$all_orders_count = $counts['total'];
$active_orders_count = array_sum(array_intersect_key($order_status_counts, array_flip($active_statuses)));
$history_orders_count = array_sum(array_intersect_key($order_status_counts, array_flip($history_statuses)));
$visible_orders_count = $view === 'history' ? $history_orders_count : $active_orders_count;
$orders_per_page = 50;
// Giới hạn số trang hợp lệ, quy đổi số trang thành OFFSET và truy vấn đúng nhóm trạng thái.
$total_order_pages = max(1, (int)ceil($visible_orders_count / $orders_per_page));
$order_page = min(max(1, (int)($_GET['p'] ?? 1)), $total_order_pages);
$orders = orders_get_all($orders_per_page, ($order_page - 1) * $orders_per_page, $visible_statuses);
