<?php
require_once __DIR__ . '/../../page-guard.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../../../pages/account/functions.php';

$page_title = 'Quản lý nhân sự - ChiBestShop';
if (($_SESSION['customer_role'] ?? '') !== 'admin') {
    set_flash('error', 'Chỉ Admin mới có quyền!');
    redirect(base_url('admin/?page=warehouse'));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $result = customer_create_staff([
            'name' => clean($_POST['name'] ?? ''),
            'email' => clean($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'phone' => clean($_POST['phone'] ?? ''),
            'address' => clean($_POST['address'] ?? ''),
            'role' => clean($_POST['role'] ?? ''),
        ]);
        set_flash($result['success'] ? 'success' : 'error', $result['message']);
        redirect(base_url('admin/?page=staff'));
    }
    if ($action === 'delete') {
        admin_delete_staff((int)($_POST['id'] ?? 0));
        set_flash('success', 'Đã xóa nhân viên!');
        redirect(base_url('admin/?page=staff'));
    }
}

$staff_list = admin_staff();
