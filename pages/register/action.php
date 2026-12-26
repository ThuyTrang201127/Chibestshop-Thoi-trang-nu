<?php
require_once __DIR__ . '/../page-guard.php';
require_once __DIR__ . '/../account/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!is_string($password) || !is_string($confirm_password) || $password !== $confirm_password) {
        set_flash('error', 'Mật khẩu nhập lại không khớp!');
    } else {
        $result = customer_register([
            'name' => clean($_POST['name'] ?? ''),
            'email' => clean($_POST['email'] ?? ''),
            'password' => $password,
            'phone' => clean($_POST['phone'] ?? ''),
            'address' => clean($_POST['address'] ?? ''),
        ]);

        if ($result['success']) {
            set_flash('success', $result['message'] . ' Vui lòng đăng nhập!');
            redirect(base_url('index.php?page=login'));
        }

        set_flash('error', $result['message']);
    }
}

$page_title = 'Đăng Ký - ChiBestShop';
