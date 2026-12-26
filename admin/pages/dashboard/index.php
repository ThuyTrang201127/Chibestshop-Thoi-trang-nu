<?php require_once dirname(__DIR__, 2) . '/page-guard.php'; ?>

<h1 class="page-title"><i class="fas fa-tachometer-alt"></i> Tổng quan</h1>

<div class="stats-grid">
    <div class="stat-card"><i class="fas fa-box"></i><div class="stat-info"><span class="stat-value"><?php echo $total_products; ?></span><span class="stat-label">Sản phẩm</span></div></div>
    <div class="stat-card"><i class="fas fa-layer-group"></i><div class="stat-info"><span class="stat-value"><?php echo $total_variants; ?></span><span class="stat-label">Biến thể</span></div></div>
    <div class="stat-card"><i class="fas fa-users"></i><div class="stat-info"><span class="stat-value"><?php echo $total_customers; ?></span><span class="stat-label">Khách hàng</span></div></div>
    <div class="stat-card"><i class="fas fa-clipboard-list"></i><div class="stat-info"><span class="stat-value"><?php echo $total_orders; ?></span><span class="stat-label">Đơn hàng</span></div></div>
    <div class="stat-card warning"><i class="fas fa-clock"></i><div class="stat-info"><span class="stat-value"><?php echo $pending_orders; ?></span><span class="stat-label">Chờ xử lý</span></div></div>
    <div class="stat-card success"><i class="fas fa-money-bill-wave"></i><div class="stat-info"><span class="stat-value"><?php echo format_price($total_revenue); ?></span><span class="stat-label">Doanh thu</span></div></div>
    <div class="stat-card warning"><i class="fas fa-exclamation-triangle"></i><div class="stat-info"><span class="stat-value"><?php echo $low_stock_count; ?></span><span class="stat-label">Sắp hết hàng</span></div></div>
    <div class="stat-card danger"><i class="fas fa-times-circle"></i><div class="stat-info"><span class="stat-value"><?php echo $out_of_stock; ?></span><span class="stat-label">Hết hàng</span></div></div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-top: 20px;">
    <div class="admin-card">
        <h3 style="margin-bottom: 15px; color: var(--brown-dark);"><i class="fas fa-clipboard-list"></i> Đơn hàng gần đây</h3>
        <div class="data-table-container">
            <table class="data-table">
                <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Tổng tiền</th><th>Trạng thái</th><th>Ngày</th></tr></thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td><strong><?php echo $order['order_code']; ?></strong></td>
                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                        <td><?php echo format_price($order['final_amount']); ?></td>
                        <td><span class="status-badge <?php echo $order['status'] === 'delivered' ? 'success' : ($order['status'] === 'cancelled' ? 'danger' : ($order['status'] === 'pending' ? 'warning' : 'primary')); ?>"><?php echo get_order_status_label($order['status']); ?></span></td>
                        <td style="font-size: 13px;"><?php echo format_date($order['created_at']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-card">
        <h3 style="margin-bottom: 15px; color: var(--brown-dark);"><i class="fas fa-exclamation-triangle"></i> Cảnh báo tồn kho</h3>
        <?php if (empty($low_stock_products)): ?>
            <p style="color: var(--text-light); padding: 20px; text-align: center;">
                <i class="fas fa-check-circle" style="color: var(--success); font-size: 40px;"></i><br>
                Tất cả sản phẩm đều đủ hàng!
            </p>
        <?php else: ?>
            <?php foreach ($low_stock_products as $p): ?>
            <div style="display: flex; align-items: center; gap: 12px; padding: 12px; border-bottom: 1px solid var(--brown-lighter);">
                <img src="<?php echo e(product_image($p['image'])); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;" onerror="this.src='<?php echo asset('images/placeholder.svg'); ?>'">
                <div style="flex: 1;">
                    <div style="font-weight: 500; font-size: 14px;"><?php echo htmlspecialchars($p['name']); ?></div>
                    <div style="font-size: 12px; color: var(--text-light);">Còn lại: <strong style="color: <?php echo $p['total_stock'] == 0 ? 'var(--danger)' : 'var(--warning)'; ?>"><?php echo $p['total_stock']; ?></strong></div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
