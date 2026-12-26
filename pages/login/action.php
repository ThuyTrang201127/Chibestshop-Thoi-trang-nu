<?php
require_once __DIR__ . '/../page-guard.php';
require_once __DIR__ . '/../account/functions.php';

if (customer_is_logged_in()) {
    redirect(base_url());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = customer_login(clean($_POST['email'] ?? ''), $_POST['password'] ?? '');
    if ($result['success']) {
        set_flash('success', 'Đăng nhập thành công!');
        redirect(customer_can_access_admin() ? base_url('admin/') : base_url());
    }

    set_flash('error', $result['message']);
}

$page_title = 'Đăng Nhập - ChiBestShop';
