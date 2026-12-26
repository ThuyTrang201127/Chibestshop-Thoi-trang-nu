<?php
if (!isset($_SESSION['customer_id'])) {
    redirect(base_url('admin/index.php?page=login'));
}
$role = $_SESSION['customer_role'] ?? '';
if (!in_array($role, ['admin', 'warehouse_staff'])) {
    set_flash('error', 'Bạn không có quyền truy cập!');
    redirect(base_url());
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin - ChiBestShop'; ?></title>
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>?v=<?php echo filemtime(BASE_PATH . '/assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>?v=<?php echo filemtime(BASE_PATH . '/assets/css/admin.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="admin-container">
    <?php include BASE_PATH . '/layouts/admin/sidebar.php'; ?>
    <div class="admin-content">
        <div class="admin-topbar">
            <div class="admin-user">
                <i class="fas fa-user-circle"></i>
                <span><?php echo htmlspecialchars($_SESSION['customer_name']); ?></span>
                <span class="role-badge <?php echo $role; ?>"><?php echo $role === 'admin' ? 'Admin' : 'Nhân viên kho'; ?></span>
            </div>
            <div class="admin-actions">
                <a href="<?php echo base_url(); ?>" class="btn btn-outline btn-sm"><i class="fas fa-store"></i> Xem trang chủ</a>
                <form method="POST" action="<?php echo base_url('admin/'); ?>" style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="logout">
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Đăng xuất</button>
                </form>
            </div>
        </div>

        <?php if ($flash): ?>
        <div class="flash-message flash-<?php echo $flash['type']; ?>">
            <?php echo htmlspecialchars($flash['message']); ?>
            <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-size:18px;">&times;</button>
        </div>
        <?php endif; ?>