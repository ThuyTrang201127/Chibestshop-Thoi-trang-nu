<?php require_once dirname(__DIR__, 2) . '/page-guard.php'; ?>

<h1 class="page-title"><i class="fas fa-clipboard-list"></i> Quản lý Đơn hàng</h1>

<!-- Chuyển giữa các đơn đang xử lý và các đơn đã giao/đã hủy. -->
<div style="display: flex; gap: 10px; margin-block-end: 20px; flex-wrap: wrap;">
    <a href="<?php echo base_url('admin/?page=orders&view=active'); ?>"
       class="btn <?php echo $view === 'active' ? 'btn-primary' : 'btn-outline'; ?> btn-sm">
        Đang xử lý (<?php echo $active_orders_count; ?>)
    </a>
    <a href="<?php echo base_url('admin/?page=orders&view=history'); ?>"
       class="btn <?php echo $view === 'history' ? 'btn-primary' : 'btn-outline'; ?> btn-sm">
        Lịch sử đơn hàng (<?php echo $history_orders_count; ?>)
    </a>
</div>

<div class="data-table-container">
    <!-- Danh sách đơn; mỗi hàng có thông tin khách, thanh toán và trạng thái hiện tại. -->
    <?php if (empty($orders)): ?>
        <p style="color: var(--text-light); padding: 20px;">
            <?php echo $view === 'history' ? 'Chưa có đơn hàng nào đã giao hoặc đã hủy.' : 'Không có đơn hàng nào đang xử lý.'; ?>
        </p>
    <?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Thanh toán</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($order['order_code']); ?></strong></td>
                <td>
                    <?php echo htmlspecialchars($order['customer_name']); ?><br>
                    <small style="color: var(--text-light);"><?php echo htmlspecialchars($order['shipping_phone']); ?></small>
                </td>
                <td style="font-size: 13px;"><?php echo format_date($order['created_at']); ?></td>
                <td><strong><?php echo format_price($order['final_amount']); ?></strong></td>
                <td>
                    <span class="status-badge <?php echo $order['payment_status'] === 'paid' ? 'success' : 'warning'; ?>">
                        <?php echo $order['payment_status'] === 'paid' ? 'Đã TT' : 'Chưa TT'; ?>
                    </span>
                </td>
                <td>
                    <?php
                    $status_class = match ($order['status']) {
                        'pending' => 'warning',
                        'confirmed', 'processing', 'shipping' => 'primary',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                        default => ''
                    };
                    ?>
                    <span class="status-badge <?php echo $status_class; ?>">
                        <?php echo get_order_status_label($order['status']); ?>
                    </span>
                </td>
                <td style="white-space: nowrap;">
                    <?php
                    // Chỉ cho phép chuyển nhanh sang bước trạng thái kế tiếp trong danh sách đang xử lý.
                    $next_status = match ($order['status']) {
                        'pending' => 'confirmed',
                        'confirmed', 'processing' => 'shipping',
                        'shipping' => 'delivered',
                        default => null
                    };
                    $next_status_labels = [
                        'confirmed' => 'Xác nhận',
                        'shipping' => 'Chuyển sang giao hàng',
                        'delivered' => 'Đã giao',
                    ];
                    ?>
                    <?php if ($view === 'active' && $next_status !== null): ?>
                    <form method="POST" action="" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="update_order_status">
                        <input type="hidden" name="order_id" value="<?php echo (int)$order['id']; ?>">
                        <input type="hidden" name="status" value="<?php echo $next_status; ?>">
                        <input type="hidden" name="view" value="<?php echo $view; ?>">
                        <button type="submit" class="btn <?php echo $next_status === 'confirmed' || $next_status === 'delivered' ? 'btn-success' : 'btn-primary'; ?> btn-sm">
                            <?php echo htmlspecialchars($next_status_labels[$next_status]); ?>
                        </button>
                    </form>
                    <?php endif; ?>
                    <a href="<?php echo base_url('admin/?page=order-detail&id=' . (int)$order['id']); ?>"
                       class="btn btn-outline btn-sm" aria-label="Xem đơn hàng">
                        <i class="fas fa-eye"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php if ($total_order_pages > 1): ?>
<!-- Điều hướng các trang đơn hàng theo chế độ xem đang chọn. -->
<div style="display: flex; justify-content: center; align-items: center; gap: 12px; margin-block-start: 20px;">
    <?php if ($order_page > 1): ?>
        <a class="btn btn-outline btn-sm" href="<?php echo base_url('admin/?page=orders&view=' . $view . '&p=' . ($order_page - 1)); ?>">
            <i class="fas fa-chevron-left"></i> Trước
        </a>
    <?php endif; ?>
    <span>Trang <?php echo $order_page; ?> / <?php echo $total_order_pages; ?></span>
    <?php if ($order_page < $total_order_pages): ?>
        <a class="btn btn-outline btn-sm" href="<?php echo base_url('admin/?page=orders&view=' . $view . '&p=' . ($order_page + 1)); ?>">
            Sau <i class="fas fa-chevron-right"></i>
        </a>
    <?php endif; ?>
</div>
<?php endif; ?>
