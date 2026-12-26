<?php require_once __DIR__ . '/../page-guard.php'; ?>

<div class="container page-container">
    <h1 class="page-title">Giỏ Hàng</h1>
    
    <!-- Giỏ trống thì mời tiếp tục mua sắm; nếu có hàng thì hiển thị danh sách và tổng tiền. -->
    <?php if ($cart_is_empty): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-bag"></i>
            <h2>Giỏ hàng trống</h2>
            <p>Hãy thêm sản phẩm yêu thích vào giỏ hàng nhé!</p>
            <a href="<?php echo base_url(); ?>" class="btn btn-primary">Tiếp tục mua sắm</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-items">
                <form id="cart-update-form" method="POST" action="">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="update">
                </form>

                <!-- Mỗi dòng hiển thị một biến thể đã chọn, số lượng, thành tiền và nút xóa. -->
                <?php foreach ($cart_items as $item): ?>
                <div class="cart-item">
                    <div class="cart-item-image">
                        <img src="<?php echo e(product_image($item['product_image'])); ?>"
                             alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                    </div>
                    <div class="cart-item-info">
                        <h3>
                            <a href="<?php echo base_url('index.php?page=product-detail&slug=' . $item['product_slug']); ?>">
                                <?php echo htmlspecialchars($item['product_name']); ?>
                            </a>
                        </h3>
                        <p class="item-variant">
                            Size: <strong><?php echo $item['size_name']; ?></strong> | 
                            Màu: <strong><?php echo $item['color_name']; ?></strong>
                            <span style="display:inline-block;inline-size:14px;block-size:14px;background:<?php echo $item['hex_code']; ?>;border:1px solid #ddd;border-radius:50%;vertical-align:middle;margin-inline-start:5px;"></span>
                        </p>
                        <p class="item-price"><?php echo format_price($item['unit_price']); ?></p>
                    </div>
                    <div class="cart-item-quantity">
                        <input type="number" name="quantities[<?php echo $item['id']; ?>]"
                               value="<?php echo (int)$item['quantity']; ?>" min="1" max="99" form="cart-update-form">
                    </div>
                    <div class="cart-item-subtotal">
                        <strong><?php echo format_price($item['unit_price'] * $item['quantity']); ?></strong>
                    </div>
                    <div class="cart-item-remove">
                        <form method="POST" action="" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <div style="margin-block-start: 20px; display: flex; gap: 10px;">
                    <button type="submit" form="cart-update-form" class="btn btn-secondary">
                        <i class="fas fa-sync"></i> Cập nhật
                    </button>
                    <form id="cart-clear-form" method="POST" action="" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="clear">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Xóa tất cả
                        </button>
                    </form>
                    <a href="<?php echo base_url(); ?>" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i> Tiếp tục mua sắm
                    </a>
                </div>
            </div>
            
            <!-- Tóm tắt tiền hàng, phí giao hàng và liên kết sang bước thanh toán. -->
            <div class="cart-summary">
                <h3 style="margin-block-end: 15px; color: var(--brown-dark);">Tổng đơn hàng</h3>
                <div class="summary-row">
                    <span>Tạm tính:</span>
                    <span><?php echo format_price($cart_total); ?></span>
                </div>
                <div class="summary-row">
                    <span>Phí vận chuyển:</span>
                    <span><?php echo $shipping_fee == 0 ? '<span class="free">MIỄN PHÍ</span>' : format_price($shipping_fee); ?></span>
                </div>
                <?php if ($cart_total < 500000): ?>
                    <p class="free-ship-hint" style="font-size: 12px; color: var(--text-light); margin: 10px 0;">
                        <i class="fas fa-truck"></i> 
                        Thêm <?php echo format_price(500000 - $cart_total); ?> để được miễn phí vận chuyển!
                    </p>
                <?php endif; ?>
                <div class="summary-row total">
                    <span>Tổng cộng:</span>
                    <span class="total-price"><?php echo format_price($final_total); ?></span>
                </div>
                <a href="<?php echo base_url('index.php?page=checkout'); ?>" class="btn btn-primary btn-block" style="margin-block-start: 15px;">
                    <i class="fas fa-credit-card"></i> Thanh toán
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="<?php echo asset('js/cart.js'); ?>"></script>
