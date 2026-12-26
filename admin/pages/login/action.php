<?php
require_once __DIR__ . '/../../page-guard.php';
$page_title = 'Đăng nhập Admin - ChiBestShop';
if (isset($_SESSION['customer_id']) && in_array($_SESSION['customer_role'] ?? '', ['admin', 'warehouse_staff'], true)) {
    redirect(base_url('admin/'));
}

$login_email = is_string($_POST['email'] ?? null) ? $_POST['email'] : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = customer_login(clean($_POST['email'] ?? ''), $_POST['password'] ?? '');
    if ($result['success']) {
        if (in_array($result['customer']['role'], ['admin', 'warehouse_staff'], true)) {
            set_flash('success', 'Đăng nhập thành công!');
            redirect(base_url('admin/'));
        }
        customer_logout();
        set_flash('error', 'Tài khoản này không có quyền truy cập admin!');
    } else {
        set_flash('error', $result['message']);
    }
}
