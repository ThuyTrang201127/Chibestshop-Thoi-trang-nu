<?php
function handle_public_request_actions() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'logout') {
        customer_logout();
        set_flash('success', 'Đã đăng xuất!');
        redirect(base_url());
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['wishlist_action'])) {
        return;
    }

    $is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    $respond = static function ($payload) use ($is_ajax) {
        if ($is_ajax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($payload, JSON_UNESCAPED_UNICODE);
            exit;
        }
    };

    if ($_POST['wishlist_action'] !== 'toggle') {
        if ($is_ajax) {
            $respond(['success' => false, 'message' => 'Thao tác không hợp lệ!']);
        }
        set_flash('error', 'Thao tác yêu thích không hợp lệ!');
        redirect(base_url());
    }

    if (!customer_is_logged_in()) {
        if ($is_ajax) {
            $respond([
                'success' => false,
                'require_login' => true,
                'login_url' => base_url('index.php?page=login'),
                'message' => 'Vui lòng đăng nhập!'
            ]);
        }
        set_flash('error', 'Vui lòng đăng nhập để sử dụng danh sách yêu thích!');
        redirect(base_url('index.php?page=login'));
    }

    $product_id = (int)($_POST['product_id'] ?? 0);
    if ($product_id < 1 || !product_get_by_id($product_id)) {
        if ($is_ajax) {
            $respond(['success' => false, 'message' => 'Sản phẩm không tồn tại!']);
        }
        set_flash('error', 'Sản phẩm không tồn tại!');
        $return_url = $_SERVER['HTTP_REFERER'] ?? base_url();
        if (!str_starts_with($return_url, 'http')) {
            $return_url = base_url();
        }
        redirect($return_url);
    }

    $result = wishlist_toggle($_SESSION['customer_id'], $product_id);
    if ($is_ajax) {
        $result['wishlist_count'] = (int)wishlist_count_by_customer($_SESSION['customer_id']);
        $respond($result);
    }

    set_flash($result['success'] ? 'success' : 'error', $result['message']);
    $return_url = $_SERVER['HTTP_REFERER'] ?? base_url();
    if (!str_starts_with($return_url, 'http')) {
        $return_url = base_url();
    }
    redirect($return_url);
}
