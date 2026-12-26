<?php
require_once __DIR__ . '/../page-guard.php';

// POST được dùng cho thao tác thay đổi giỏ; GET chỉ nạp dữ liệu để hiển thị trang.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Trường action cho biết form yêu cầu thêm, cập nhật, xóa một món hay xóa toàn bộ.
    switch ($action) {
        case 'add':
            // Chuyển ID và số lượng nhận từ form sang kiểu số trước khi gọi hàm giỏ hàng.
            $result = cart_add(
                (int)($_POST['product_id'] ?? 0),
                (int)($_POST['variant_id'] ?? 0),
                (int)($_POST['quantity'] ?? 1)
            );
            if (isset($_POST['buy_now']) && $result['success']) {
                redirect(base_url('index.php?page=checkout'));
            }
            // AJAX cần JSON để cập nhật giao diện mà không tải lại; form thường dùng flash.
            $is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
                && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
            if ($is_ajax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode($result + ['cart_count' => (int)cart_get_total_items()], JSON_UNESCAPED_UNICODE);
                exit;
            }
            // Với form thường, lưu thông báo vào session để hiển thị sau khi chuyển trang.
            set_flash($result['success'] ? 'success' : 'error', $result['message']);
            break;
        case 'update':
            // Mỗi phần tử quantities có ID dòng giỏ làm khóa và số lượng mới làm giá trị.
            foreach ($_POST['quantities'] ?? [] as $item_id => $qty) {
                cart_update_quantity((int)$item_id, (int)$qty);
            }
            set_flash('success', 'Đã cập nhật giỏ hàng!');
            break;
        case 'remove':
            cart_remove((int)($_POST['item_id'] ?? 0));
            set_flash('success', 'Đã xóa sản phẩm!');
            break;
        case 'clear':
            cart_clear();
            set_flash('success', 'Đã xóa toàn bộ giỏ hàng!');
            break;
    }
    // Mẫu POST/Redirect/GET tránh gửi lại thao tác khi tải lại trang.
    redirect(base_url('index.php?page=cart'));
}

// Nạp nội dung và số tiền giỏ hàng cho trang; miễn phí giao hàng từ 500.000 đồng.
$page_title = 'Giỏ Hàng - ChiBestShop';
$cart_is_empty = cart_is_empty();
$cart_items = cart_get_items();
$cart_total = cart_get_total();
$shipping_fee = $cart_total >= 500000 ? 0 : 30000;
$final_total = $cart_total + $shipping_fee;
