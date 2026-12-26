<?php
require_once __DIR__ . '/../page-guard.php';
require_once __DIR__ . '/functions.php';

// Chỉ khách đã đăng nhập mới được tiếp tục đặt hàng.
require_login();

// Khi khách gửi form thanh toán, lấy giỏ hiện tại và không cho đặt đơn nếu giỏ rỗng.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cart_items = cart_get_items();

    if (cart_is_empty()) {
        set_flash('error', 'Giỏ hàng trống!');
        redirect(base_url('index.php?page=cart'));
    }

    // Làm sạch dữ liệu văn bản nhận từ form trước khi dùng trong nghiệp vụ tạo đơn.
    $shipping_info = [
        'name' => clean($_POST['name'] ?? ''),
        'phone' => clean($_POST['phone'] ?? ''),
        'address' => clean($_POST['address'] ?? ''),
        'payment_method' => clean($_POST['payment_method'] ?? ''),
        'note' => clean($_POST['note'] ?? ''),
    ];

    if (empty($shipping_info['name']) || empty($shipping_info['phone']) || empty($shipping_info['address'])) {
        set_flash('error', 'Vui lòng điền đầy đủ thông tin giao hàng!');
    } else {
        // Hàm nghiệp vụ tạo đơn sẽ lưu đơn, chi tiết và cập nhật tồn kho.
        $result = order_create_from_cart($_SESSION['customer_id'], $cart_items, $shipping_info);
        if ($result['success']) {
            // Đóng giỏ đã đặt hàng, báo mã đơn rồi chuyển khách sang trang xem đơn.
            cart_convert_to_order($result['order_id']);
            set_flash('success', 'Đặt hàng thành công! Mã đơn: ' . $result['order_code']);
            redirect(base_url('index.php?page=account&order=' . $result['order_code']));
        }

        set_flash('error', $result['message'] ?? 'Có lỗi xảy ra!');
    }
}

// Nếu chưa chuyển hướng, nạp lại dữ liệu để render form/tóm tắt checkout.
$page_title = 'Thanh Toán - ChiBestShop';
$cart_is_empty = cart_is_empty();
$cart_items = cart_get_items();
$cart_total = cart_get_total();
$shipping_fee = $cart_total >= 500000 ? 0 : 30000;
$final_total = $cart_total + $shipping_fee;
$customer = customer_get_by_id($_SESSION['customer_id']);
