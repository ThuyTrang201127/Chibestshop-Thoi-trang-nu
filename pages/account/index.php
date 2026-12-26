<?php require_once __DIR__ . '/../page-guard.php'; ?>

<div class="container page-container">
    <h1 class="page-title">Tài khoản của tôi</h1>
    
    <div style="display: grid; grid-template-columns: 250px 1fr; gap: 30px;">
        <div class="cart-summary">
            <div style="text-align: center; margin-block-end: 20px;">
                <i class="fas fa-user-circle" style="font-size: 60px; color: var(--brown-primary);"></i>
                <h3 style="margin-block-start: 10px;"><?php echo htmlspecialchars($customer['name']); ?></h3>
                <p style="color: var(--text-light); font-size: 13px;"><?php echo htmlspecialchars($customer['email']); ?></p>
            </div>
            <a href="<?php echo base_url('index.php?page=account'); ?>" class="btn btn-outline btn-block" style="margin-block-end: 10px;">
                <i class="fas fa-box"></i> Đơn hàng của tôi
            </a>
            <a href="<?php echo base_url('index.php?page=account&wish=1'); ?>" class="btn btn-outline btn-block" style="margin-block-end: 10px;">
            <i class="fas fa-heart" style="color: var(--danger);"></i> Yêu thích 
                (<span class="account-wishlist-count"><?php echo $wishlist_count; ?></span>)
            </a>
            <form method="POST" action="<?php echo base_url('index.php'); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="btn btn-danger btn-block">
                    <i class="fas fa-sign-out-alt"></i> Đăng xuất
                </button>
            </form>
        </div>
        
        <div>
            <?php if ($show_wishlist): ?>
    <!-- TAB WISHLIST -->
    <h2 style="margin-block-end: 20px; color: var(--brown-dark);">
        <i class="fas fa-heart" style="color: var(--danger);"></i> Sản phẩm yêu thích
    </h2>
    
    <?php 
    if (empty($wish_items)): 
    ?>
        <div class="empty-cart">
            <i class="far fa-heart" style="font-size: 60px; color: var(--brown-lighter);"></i>
            <h2>Chưa có sản phẩm yêu thích</h2>
            <a href="<?php echo base_url(); ?>" class="btn btn-primary">Khám phá sản phẩm</a>
        </div>
    <?php else: ?>
        <div style="margin-block-end: 15px; text-align: end;">
            <form method="POST" action="" style="display: inline;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="wish_action" value="clear">
                <button type="submit" class="btn btn-outline btn-sm" 
                        onclick="return confirm('Xóa toàn bộ danh sách yêu thích?')">
                    <i class="fas fa-trash"></i> Xóa tất cả
                </button>
            </form>
        </div>
        
        <div class="products-grid">
            <?php foreach ($wish_items as $p): 
                $dp = product_price($p);
            ?>
            <div class="product-card">
                <div class="product-image">
                    <a href="<?php echo base_url('index.php?page=product-detail&slug=' . $p['slug']); ?>">
                        <img src="<?php echo e(product_image($p['image'])); ?>"
                             onerror="this.src='<?php echo asset('images/placeholder.svg'); ?>'">
                    </a>
                    <form method="POST" action="<?php echo base_url('index.php?page=account&wish=1'); ?>" style="position:absolute;inset-block-start:10px;inset-inline-end:10px;z-index:3;margin:0;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="wish_action" value="remove">
                        <input type="hidden" name="product_id" value="<?php echo $p['product_id']; ?>">
                        <button type="submit" class="btn-wishlist active" title="Bỏ yêu thích">
                            <i class="fas fa-heart"></i>
                        </button>
                    </form>
                </div>
                <div class="product-info">
                    <span class="product-category"><?php echo htmlspecialchars($p['category_name'] ?? ''); ?></span>
                    <h3 class="product-name">
                        <a href="<?php echo base_url('index.php?page=product-detail&slug=' . $p['slug']); ?>">
                            <?php echo htmlspecialchars($p['name']); ?>
                        </a>
                    </h3>
                    <div class="product-price">
                        <span class="current-price"><?php echo format_price($dp); ?></span>
                    </div>
                    <div class="wishlist-actions" style="display:flex;gap:8px;margin-block-start:10px;">
                        <a href="<?php echo base_url('index.php?page=product-detail&slug=' . $p['slug']); ?>" 
                           class="btn btn-primary btn-sm" style="flex:1;">
                            <i class="fas fa-eye"></i> Xem
                        </a>
                        <form method="POST" action="<?php echo base_url('index.php?page=account&wish=1'); ?>" style="flex:1;">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="wish_action" value="remove">
                            <input type="hidden" name="product_id" value="<?php echo $p['product_id']; ?>">
                            <button type="submit" class="btn btn-outline btn-sm" style="inline-size:100%;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<?php elseif ($view_order): ?>
    <!-- TAB ĐƠN HÀNG CHI TIẾT (giữ nguyên code cũ) -->
    ...
                <h2 style="margin-block-end: 20px; color: var(--brown-dark);">
                    Đơn hàng #<?php echo $view_order['order_code']; ?>
                    <span style="font-size: 14px; padding: 4px 10px; background: var(--brown-bg); border-radius: 4px; margin-inline-start: 10px;">
                        <?php echo get_order_status_label($view_order['status']); ?>
                    </span>
                </h2>
                <div class="cart-items">
                    <?php foreach ($order_items as $item): ?>
                    <div class="cart-item">
                        <img src="<?php echo e(product_image($item['product_image'])); ?>"
                             style="inline-size: 80px; block-size: 80px; object-fit: cover; border-radius: var(--radius);">
                        <div>
                            <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                            <p style="color: var(--text-light); font-size: 13px;">
                                Size: <?php echo $item['size_name']; ?> | Màu: <?php echo $item['color_name']; ?>
                            </p>
                            <p style="color: var(--brown-primary); font-weight: bold;">
                                <?php echo format_price($item['unit_price']); ?> × <?php echo $item['quantity']; ?>
                            </p>
                        </div>
                        <div style="text-align: end;">
                            <strong><?php echo format_price($item['subtotal']); ?></strong>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <a href="<?php echo base_url('index.php?page=account'); ?>" class="btn btn-outline" style="margin-block-start: 15px;">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            <?php else: ?>
                <h2 style="margin-block-end: 20px; color: var(--brown-dark);">Đơn hàng của tôi</h2>
                <?php if (empty($orders)): ?>
                    <div class="empty-cart">
                        <i class="fas fa-box-open"></i>
                        <h2>Chưa có đơn hàng</h2>
                        <a href="<?php echo base_url(); ?>" class="btn btn-primary">Mua sắm ngay</a>
                    </div>
                <?php else: ?>
                    <div class="cart-items">
                        <?php foreach ($orders as $order): ?>
                        <div style="padding: 15px; border-block-end: 1px solid var(--brown-lighter);">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-block-end: 10px;">
                                <div>
                                    <strong>Mã đơn: <?php echo $order['order_code']; ?></strong>
                                    <span style="color: var(--text-light); font-size: 13px; margin-inline-start: 10px;">
                                        <?php echo format_date($order['created_at']); ?>
                                    </span>
                                </div>
                                <span style="padding: 4px 10px; background: var(--brown-bg); border-radius: 4px; font-size: 13px;">
                                    <?php echo get_order_status_label($order['status']); ?>
                                </span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="color: var(--brown-primary); font-weight: bold; font-size: 16px;">
                                    Tổng: <?php echo format_price($order['final_amount']); ?>
                                </span>
                                <a href="<?php echo base_url('index.php?page=account&order=' . $order['order_code']); ?>" 
                                   class="btn btn-outline btn-sm">
                                    Xem chi tiết
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
