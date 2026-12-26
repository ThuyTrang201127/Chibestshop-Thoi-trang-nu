<?php
$current_page = $_GET['page'] ?? 'dashboard';
$option_pages = ['categories', 'sizes', 'colors'];
$is_product_options_page = $current_page === 'product-options'
    || in_array($current_page, $option_pages, true);
$active_option = $current_page === 'product-options'
    ? ($_GET['section'] ?? 'categories')
    : $current_page;
$role = $_SESSION['customer_role'] ?? '';
?>
<div class="admin-sidebar">
    <div class="sidebar-logo">
        <h2>Chi<span>Best</span>Shop</h2>
        <p>Quản trị cửa hàng</p>
    </div>
    <ul class="sidebar-menu">
        <li><a href="<?php echo base_url('admin/?page=dashboard'); ?>" class="<?php echo $current_page === 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Tổng quan</a></li>
        
        <li class="menu-group-title">QUẢN LÝ SẢN PHẨM</li>
        <li><a href="<?php echo base_url('admin/?page=products'); ?>" class="<?php echo $current_page === 'products' ? 'active' : ''; ?>"><i class="fas fa-box"></i> Sản phẩm</a></li>
        <li><a href="<?php echo base_url('admin/?page=variants'); ?>" class="<?php echo $current_page === 'variants' ? 'active' : ''; ?>"><i class="fas fa-layer-group"></i> Biến thể</a></li>
        <li><a href="<?php echo base_url('admin/?page=product-options&section=' . rawurlencode(in_array($active_option, $option_pages, true) ? $active_option : 'categories')); ?>" class="<?php echo $is_product_options_page ? 'active' : ''; ?>"><i class="fas fa-tags"></i> Danh mục & thuộc tính</a></li>
        
        <li class="menu-group-title">QUẢN LÝ KHO</li>
        <li><a href="<?php echo base_url('admin/?page=warehouse'); ?>" class="<?php echo $current_page === 'warehouse' || $current_page === 'inventory' ? 'active' : ''; ?>"><i class="fas fa-warehouse"></i> Kho hàng</a></li>
        
        <li class="menu-group-title">ĐƠN HÀNG</li>
        <li><a href="<?php echo base_url('admin/?page=orders'); ?>" class="<?php echo $current_page === 'orders' ? 'active' : ''; ?>"><i class="fas fa-clipboard-list"></i> Đơn hàng</a></li>
        
        <?php if ($role === 'admin'): ?>
        <li class="menu-group-title">HỆ THỐNG</li>
        <li><a href="<?php echo base_url('admin/?page=customers'); ?>" class="<?php echo $current_page === 'customers' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Khách hàng</a></li>
        <li><a href="<?php echo base_url('admin/?page=staff'); ?>" class="<?php echo $current_page === 'staff' ? 'active' : ''; ?>"><i class="fas fa-user-shield"></i> Nhân sự</a></li>
        <?php endif; ?>
    </ul>
</div>