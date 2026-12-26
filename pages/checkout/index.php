<?php require_once __DIR__ . '/../page-guard.php'; ?>

<div class="container page-container">
    <h1 class="page-title">Thanh Toán</h1>
    
    <!-- Không cho tiếp tục đặt hàng khi giỏ trống. -->
    <?php if ($cart_is_empty): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-bag"></i>
            <h2>Giỏ hàng trống</h2>
            <a href="<?php echo base_url(); ?>" class="btn btn-primary">Mua sắm ngay</a>
        </div>
    <?php else: ?>
        <form method="POST" action="">
            <?php echo csrf_field(); ?>
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
                <!-- Form nhận thông tin giao hàng, phương thức thanh toán và ghi chú. -->
                <div>
                    <div class="cart-items" style="margin-bottom: 20px;">
                        <h3 style="margin-bottom: 15px; color: var(--brown-dark);">
                            <i class="fas fa-map-marker-alt"></i> Thông tin giao hàng
                        </h3>
                        <div style="display: grid; gap: 15px;">
                            <!-- Tóm tắt mặt hàng và tổng tiền trước khi khách xác nhận đặt hàng. -->
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Họ tên *</label>
                                <input type="text" name="name" required 
                                       value="<?php echo htmlspecialchars($customer['name'] ?? ''); ?>"
                                       style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Số điện thoại *</label>
                                <input type="tel" name="phone" required 
                                       value="<?php echo htmlspecialchars($customer['phone'] ?? ''); ?>"
                                       style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Địa chỉ giao hàng *</label>
                                <textarea name="address" required rows="3"
                                          style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"><?php echo htmlspecialchars($customer['address'] ?? ''); ?></textarea>
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Phương thức thanh toán *</label>
                                <select name="payment_method" required
                                        style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
                                    <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                                    <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                                    <option value="momo">Ví MoMo</option>
                                    <option value="zalopay">ZaloPay</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Ghi chú</label>
                                <textarea name="note" rows="2" placeholder="Ghi chú về đơn hàng..."
                                          style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div>
                    <div class="cart-summary">
                        <h3 style="margin-bottom: 15px; color: var(--brown-dark);">Đơn hàng của bạn</h3>
                        
                        <?php foreach ($cart_items as $item): ?>
                        <div style="display: flex; gap: 10px; padding: 10px 0; border-bottom: 1px solid var(--brown-lighter);">
                            <img src="<?php echo e(product_image($item['product_image'])); ?>"
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                            <div style="flex: 1; font-size: 13px;">
                                <div style="font-weight: 500;"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                <div style="color: var(--text-light);">
                                    <?php echo $item['size_name']; ?> / <?php echo $item['color_name']; ?> × <?php echo $item['quantity']; ?>
                                </div>
                                <div style="color: var(--brown-primary); font-weight: bold;">
                                    <?php echo format_price($item['unit_price'] * $item['quantity']); ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="summary-row">
                            <span>Tạm tính:</span>
                            <span><?php echo format_price($cart_total); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Phí vận chuyển:</span>
                            <span><?php echo $shipping_fee == 0 ? '<span class="free">MIỄN PHÍ</span>' : format_price($shipping_fee); ?></span>
                        </div>
                        <div class="summary-row total">
                            <span>Tổng cộng:</span>
                            <span class="total-price"><?php echo format_price($final_total); ?></span>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block" style="margin-top: 15px;">
                            <i class="fas fa-check"></i> Đặt hàng
                        </button>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>
