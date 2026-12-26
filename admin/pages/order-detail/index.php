<?php require_once dirname(__DIR__, 2) . '/page-guard.php'; ?>

<h1 class="page-title">
    <i class="fas fa-file-invoice"></i> Đơn hàng #<?php echo $order['order_code']; ?>
    <span class="status-badge <?php echo $order['status'] === 'delivered' ? 'success' : ($order['status'] === 'cancelled' ? 'danger' : 'warning'); ?>" style="font-size: 14px; margin-inline-start: 10px;">
        <?php echo get_order_status_label($order['status']); ?>
    </span>
</h1>

<!-- Cột trái hiển thị mặt hàng của đơn; cột phải là khách hàng, tổng tiền và trạng thái. -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
    <div>
        <!-- Chi tiết sản phẩm được lưu tại thời điểm đặt hàng. -->
        <div class="admin-card">
            <h3 style="margin-block-end: 15px;"><i class="fas fa-box-open"></i> Sản phẩm</h3>
            <?php foreach ($order_items as $item): ?>
            <div style="display: flex; gap: 15px; padding: 12px 0; border-block-end: 1px solid var(--brown-lighter);">
                <img src="<?php echo e(product_image($item['product_image'])); ?>"
                     style="inline-size: 70px; block-size: 70px; object-fit: cover; border-radius: 6px;"
                     onerror="this.src='<?php echo asset('images/placeholder.svg'); ?>'">
                <div style="flex: 1;">
                    <strong><?php echo htmlspecialchars($item['product_name']); ?></strong>
                    <div style="font-size: 13px; color: var(--text-light);">
                        Size: <?php echo $item['size_name']; ?> | Màu: <?php echo $item['color_name']; ?>
                    </div>
                    <div style="font-size: 13px;">
                        <?php echo format_price($item['unit_price']); ?> × <?php echo $item['quantity']; ?>
                    </div>
                </div>
                <div style="font-weight: bold; color: var(--brown-primary);">
                    <?php echo format_price($item['subtotal']); ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div>
        <div class="admin-card" style="margin-block-end: 20px;">
            <h3 style="margin-block-end: 15px;"><i class="fas fa-user"></i> Thông tin khách hàng</h3>
            <p><strong>Tên:</strong> <?php echo htmlspecialchars($order['shipping_name']); ?></p>
            <p><strong>SĐT:</strong> <?php echo htmlspecialchars($order['shipping_phone']); ?></p>
            <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['shipping_address']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
            <?php if ($order['note']): ?>
            <p><strong>Ghi chú:</strong> <?php echo htmlspecialchars($order['note']); ?></p>
            <?php endif; ?>
        </div>
        
        <div class="admin-card" style="margin-block-end: 20px;">
            <h3 style="margin-block-end: 15px;"><i class="fas fa-calculator"></i> Tổng tiền</h3>
            <div class="summary-row"><span>Tạm tính:</span><span><?php echo format_price($order['total_amount']); ?></span></div>
            <div class="summary-row"><span>Phí ship:</span><span><?php echo format_price($order['shipping_fee']); ?></span></div>
            <div class="summary-row"><span>Giảm giá:</span><span>-<?php echo format_price($order['discount_amount']); ?></span></div>
            <div class="summary-row total"><span>Tổng:</span><span class="total-price"><?php echo format_price($order['final_amount']); ?></span></div>
        </div>
        
        <!-- Form gửi trạng thái mới về action.php để cập nhật đơn hàng. -->
        <div class="admin-card">
            <h3 style="margin-block-end: 15px;"><i class="fas fa-cog"></i> Cập nhật trạng thái</h3>
            <form method="POST" action="">
                <?php echo csrf_field(); ?>
                <select name="status" required style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); margin-block-end: 10px;">
                    <?php foreach ($all_statuses as $k => $v): ?>
                    <option value="<?php echo $k; ?>" <?php echo $order['status'] === $k ? 'selected' : ''; ?>>
                        <?php echo $v; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-save"></i> Cập nhật
                </button>
            </form>
        </div>
    </div>
</div>

<div style="margin-block-start: 20px;">
    <a href="<?php echo base_url('admin/?page=orders'); ?>" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Quay lại danh sách
    </a>
</div>
