<?php require_once dirname(__DIR__, 2) . '/page-guard.php'; ?>

<h1 class="page-title"><i class="fas fa-warehouse"></i> Quản lý Kho</h1>

<div class="admin-tabs">
    <button class="tab-btn active" data-tab="inventory"><i class="fas fa-boxes"></i> Tồn kho</button>
    <button class="tab-btn" data-tab="movements"><i class="fas fa-history"></i> Lịch sử nhập/xuất</button>
</div>

<div class="tab-content active" id="tab-inventory">
    <h2 style="margin-block-end: 20px; color: var(--brown-dark);"><i class="fas fa-boxes"></i> Tổng quan tồn kho</h2>
    
    <div class="stats-grid">
        <div class="stat-card"><i class="fas fa-box"></i><div class="stat-info"><span class="stat-value"><?php echo count($inventory_summary); ?></span><span class="stat-label">Sản phẩm</span></div></div>
        <div class="stat-card"><i class="fas fa-warehouse"></i><div class="stat-info"><span class="stat-value"><?php echo $total_inventory_stock; ?></span><span class="stat-label">Tổng tồn kho</span></div></div>
        <div class="stat-card warning"><i class="fas fa-exclamation-triangle"></i><div class="stat-info"><span class="stat-value"><?php echo $low_stock_products_count; ?></span><span class="stat-label">Sắp hết hàng</span></div></div>
        <div class="stat-card danger"><i class="fas fa-times-circle"></i><div class="stat-info"><span class="stat-value"><?php echo $out_of_stock_products_count; ?></span><span class="stat-label">Hết hàng</span></div></div>
    </div>

    <div class="data-table-container">
        <table class="data-table">
            <thead><tr><th>Sản phẩm</th><th>SKU</th><th>Biến thể</th><th>Tồn kho</th><th>Đã bán</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
            <tbody>
                <?php foreach ($inventory_summary as $product): ?>
                <tr class="<?php echo $product['total_stock'] < 20 ? 'low-stock' : ''; ?>">
                    <td><div style="display: flex; align-items: center; gap: 10px;"><img src="<?php echo e(product_image($product['image'])); ?>" style="inline-size: 50px; block-size: 50px; object-fit: cover; border-radius: 4px;" onerror="this.src='<?php echo asset('images/placeholder.svg'); ?>'"><span><?php echo htmlspecialchars($product['product_name']); ?></span></div></td>
                    <td><code><?php echo $product['sku']; ?></code></td>
                    <td><?php echo $product['variant_count']; ?> biến thể</td>
                    <td><strong style="color: <?php echo $product['total_stock'] < 20 ? 'var(--danger)' : 'var(--success)'; ?>"><?php echo $product['total_stock']; ?></strong></td>
                    <td><?php echo $product['total_sold']; ?></td>
                    <td><?php if ($product['total_stock'] == 0): ?><span class="status-badge danger">Hết hàng</span><?php elseif ($product['total_stock'] < 20): ?><span class="status-badge warning">Sắp hết</span><?php else: ?><span class="status-badge success">Còn hàng</span><?php endif; ?></td>
                    <td><button class="btn btn-primary btn-sm" onclick="openStockInModal(<?php echo $product['product_id']; ?>, '<?php echo htmlspecialchars($product['product_name']); ?>')"><i class="fas fa-plus"></i> Nhập kho</button></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="tab-content" id="tab-movements">
    <h2 style="margin-block-end: 20px; color: var(--brown-dark);"><i class="fas fa-history"></i> Lịch sử nhập/xuất kho</h2>
    <div class="data-table-container">
        <table class="data-table">
            <thead><tr><th>Thời gian</th><th>Sản phẩm</th><th>Biến thể</th><th>Loại</th><th>Số lượng</th><th>Ghi chú</th><th>Người thực hiện</th></tr></thead>
            <tbody>
                <?php foreach ($recent_movements as $movement): ?>
                <tr>
                    <td><?php echo format_date($movement['created_at']); ?></td>
                    <td><?php echo htmlspecialchars($movement['product_name']); ?></td>
                    <td><?php echo $movement['size_name']; ?> / <?php echo $movement['color_name']; ?></td>
                    <td><span class="status-badge <?php echo $movement['type'] === 'in' ? 'success' : ($movement['type'] === 'sale' ? 'primary' : 'warning'); ?>"><?php echo get_stock_type_label($movement['type']); ?></span></td>
                    <td><strong style="color: <?php echo $movement['quantity'] > 0 ? 'var(--success)' : 'var(--danger)'; ?>"><?php echo $movement['quantity'] > 0 ? '+' : ''; ?><?php echo $movement['quantity']; ?></strong></td>
                    <td style="font-size: 13px;"><?php echo htmlspecialchars($movement['note'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($movement['created_by_name'] ?? 'System'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="stockInModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="modal-close" onclick="closeStockInModal()">&times;</span>
        <h2 style="margin-block-end: 20px; color: var(--brown-dark);"><i class="fas fa-plus-circle"></i> Nhập kho</h2>
        <form method="POST" action="">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="stock_in">
            <div style="margin-block-end: 15px;">
                <label style="display: block; margin-block-end: 5px; font-weight: 500;">Sản phẩm:</label>
                <input type="text" id="modal_product_name" readonly style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); background: var(--cream); box-sizing: border-box;">
            </div>
            <div style="margin-block-end: 15px;">
                <label style="display: block; margin-block-end: 5px; font-weight: 500;">Chọn biến thể:</label>
                <select name="variant_id" id="modal_variant_select" required style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;"></select>
            </div>
            <div style="margin-block-end: 15px;">
                <label style="display: block; margin-block-end: 5px; font-weight: 500;">Số lượng nhập:</label>
                <input type="number" name="quantity" required min="1" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;">
            </div>
            <div style="margin-block-end: 20px;">
                <label style="display: block; margin-block-end: 5px; font-weight: 500;">Ghi chú:</label>
                <textarea name="note" rows="3" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;"></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-check"></i> Xác nhận nhập kho</button>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('tab-' + this.dataset.tab).classList.add('active');
    });
});

function openStockInModal(productId, productName) {
    document.getElementById('modal_product_name').value = productName;
    document.getElementById('stockInModal').style.display = 'flex';
    
    fetch('<?php echo base_url("admin/?page=api-get-variants"); ?>&product_id=' + productId)
        .then(res => res.json())
        .then(variants => {
            const select = document.getElementById('modal_variant_select');
            select.innerHTML = variants.map(v => 
                `<option value="${v.id}">${v.size_name} / ${v.color_name} (Tồn: ${v.stock})</option>`
            ).join('');
        });
}

function closeStockInModal() {
    document.getElementById('stockInModal').style.display = 'none';
}

window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}
</script>
