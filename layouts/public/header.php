<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'ChiBestShop - Thời Trang Nữ'; ?></title>
    <meta name="description" content="<?php echo $page_description ?? 'Shop thời trang nữ ChiBest Original'; ?>">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>?v=<?php echo filemtime(BASE_PATH . '/assets/css/style.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="top-bar">
        <div class="container">
            <span><i class="fas fa-phone"></i> 0901234567</span>
            <span><i class="fas fa-envelope"></i> contact@chibestshop.com</span>
            <span><i class="fas fa-truck"></i> Freeship đơn từ 500.000₫</span>
        </div>
    </div>

    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <a href="<?php echo base_url(); ?>" class="logo">
                    <h1>Chi<span>Best</span>Shop</h1>
                    <p>ChiBest Original</p>
                </a>

                <form class="search-box" action="<?php echo base_url('index.php'); ?>" method="GET">
                    <input type="hidden" name="page" value="search">
                    <input type="text" name="q" placeholder="Tìm kiếm sản phẩm..." value="<?php echo clean($search_query); ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>

                <div class="header-actions">
        <?php if ($is_logged_in): ?>
        <!-- Icon yêu thích -->
            <a href="<?php echo base_url('index.php?page=account&wish=1'); ?>" class="action-btn wishlist-link" title="Yêu thích">
            <i class="fas fa-heart"></i>
            <?php if ($wish_count > 0): ?>
                <span class="wishlist-count"><?php echo $wish_count; ?></span>
            <?php endif; ?>
            </a>

            <a href="<?php echo base_url('index.php?page=account'); ?>" class="action-btn">
            <i class="fas fa-user"></i>
            <span><?php echo clean($_SESSION['customer_name']); ?></span>
            </a>
            <?php if ($can_access_admin): ?>
            <a href="<?php echo base_url('admin/'); ?>" class="action-btn">
                <i class="fas fa-cog"></i> Admin
            </a>
            <?php endif; ?>
             <?php else: ?>
            <a href="<?php echo base_url('index.php?page=login'); ?>" class="action-btn">
                <i class="fas fa-user"></i> Đăng nhập
                    </a>
                    <a href="<?php echo base_url('index.php?page=register'); ?>" class="action-btn">Đăng ký</a>
                <?php endif; ?>

                    <a href="<?php echo base_url('index.php?page=cart'); ?>" class="action-btn cart-btn">
                        <i class="fas fa-shopping-bag"></i>
                         <span class="cart-count"><?php echo $cart_count; ?></span>
                    </a>
                </div>
            </div>

            <nav class="main-nav">
                <ul>
                    <li><a href="<?php echo base_url(); ?>">Trang chủ</a></li>
                    <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="<?php echo base_url('index.php?page=category&slug=' . $cat['slug']); ?>">
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li><a href="<?php echo base_url('index.php?page=search&is_new=1&sort=newest'); ?>">Hàng mới về</a></li>
                    <li><a href="<?php echo base_url('index.php?page=search&is_sale=1'); ?>" style="color: var(--danger); font-weight: bold;">Sale</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <?php if ($flash): ?>
    <div class="container">
        <div class="flash-message flash-<?php echo $flash['type']; ?>">
            <?php echo htmlspecialchars($flash['message']); ?>
            <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-size:18px;">&times;</button>
        </div>
    </div>
    <?php endif; ?>