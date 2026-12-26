<?php require_once dirname(__DIR__, 2) . '/page-guard.php'; ?>

<h1 class="page-title"><i class="fas fa-layer-group"></i> Quản lý Biến thể</h1>

<?php if ($product_id == 0): ?>
<div class="admin-card">
    <h3 style="margin-block-end: 15px;">Chọn sản phẩm để quản lý biến thể</h3>
    <div class="data-table-container">
        <table class="data-table">
            <thead><tr><th>ID</th><th>Tên sản phẩm</th><th>Số biến thể</th><th>Thao tác</th></tr></thead>
            <tbody>
                <?php foreach ($all_products as $p): ?>
                <tr>
                    <td><?php echo $p['id']; ?></td>
                    <td><?php echo htmlspecialchars($p['name']); ?></td>
                    <td><?php echo $variant_counts[$p['id']] ?? 0; ?> biến thể</td>
                    <td><a href="<?php echo base_url('admin/?page=variants&product_id=' . $p['id']); ?>" class="btn btn-primary btn-sm"><i class="fas fa-layer-group"></i> Quản lý biến thể</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php else: ?>

<div style="margin-block-end: 20px;">
    <a href="<?php echo base_url('admin/?page=variants'); ?>" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Chọn sản phẩm khác</a>
    <span style="margin-inline-start: 15px; font-weight: 500;">Đang quản lý biến thể của: <strong><?php echo htmlspecialchars($product['name']); ?></strong></span>
</div>

<div class="admin-card">
    <h3 style="margin-block-end: 15px;"><i class="fas fa-plus-circle"></i> Thêm biến thể mới</h3>
    <form method="POST" action="">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
        <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; align-items: end;">
            <div class="form-group">
                <label>Size *</label>
                <select name="size_id" required style="inline-size: 100%; padding: 8px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;">
                    <option value="">-- Chọn size --</option>
                    <?php foreach ($sizes as $s): ?><option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Màu *</label>
                <select name="color_id" required style="inline-size: 100%; padding: 8px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;">
                    <option value="">-- Chọn màu --</option>
                    <?php foreach ($colors as $c): ?><option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>SKU</label>
                <input type="text" name="sku" style="inline-size: 100%; padding: 8px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;">
            </div>
            <div class="form-group">
                <label>Chênh lệch giá</label>
                <input type="number" name="price_adjust" value="0" step="1000" style="inline-size: 100%; padding: 8px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;">
            </div>
            <div class="form-group">
                <label>Tồn kho *</label>
                <input type="number" name="stock" required min="0" value="0" style="inline-size: 100%; padding: 8px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;">
            </div>
        </div>
        <button type="submit" class="btn btn-primary" style="margin-block-start: 10px;"><i class="fas fa-plus"></i> Thêm biến thể</button>
    </form>
</div>

<div class="admin-card" style="margin-block-start: 20px;">
    <h3 style="margin-block-end: 15px;"><i class="fas fa-list"></i> Danh sách biến thể (<?php echo count($variants); ?>)</h3>
    <?php if (empty($variants)): ?>
        <p style="color: var(--text-light); padding: 20px; text-align: center;">Chưa có biến thể nào.</p>
    <?php else: ?>
    <div class="data-table-container">
        <table class="data-table">
            <thead><tr><th>ID</th><th>Size</th><th>Màu</th><th>SKU</th><th>Giá gốc</th><th>Chênh lệch</th><th>Giá bán</th><th>Tồn kho</th><th>Đã bán</th><th>Thao tác</th></tr></thead>
            <tbody>
                <?php foreach ($variants as $v): 
                    $final_price = $product['price'] + $v['price_adjust'];
                ?>
                <tr>
                    <td><?php echo $v['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($v['size_name']); ?></strong></td>
                    <td><span style="display: inline-flex; align-items: center; gap: 6px;"><span style="inline-size: 16px; block-size: 16px; background: <?php echo $v['hex_code']; ?>; border: 1px solid #ddd; border-radius: 50%; display: inline-block;"></span><?php echo htmlspecialchars($v['color_name']); ?></span></td>
                    <td><code><?php echo $v['sku']; ?></code></td>
                    <td><?php echo format_price($product['price']); ?></td>
                    <td><?php echo $v['price_adjust'] > 0 ? '+' : ''; ?><?php echo format_price($v['price_adjust']); ?></td>
                    <td><strong style="color: var(--brown-primary);"><?php echo format_price($final_price); ?></strong></td>
                    <td><strong style="color: <?php echo $v['stock'] < 20 ? 'var(--danger)' : 'var(--success)'; ?>"><?php echo $v['stock']; ?></strong></td>
                    <td><?php echo $v['sold']; ?></td>
                    <td>
                        <form method="POST" action="" style="display: inline;">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="variant_id" value="<?php echo $v['id']; ?>">
                            <input type="hidden" name="sku" value="<?php echo $v['sku']; ?>">
                            <input type="hidden" name="price_adjust" value="<?php echo $v['price_adjust']; ?>">
                            <input type="number" name="stock" value="<?php echo $v['stock']; ?>" min="0" style="inline-size: 70px; padding: 4px 8px; border: 1px solid var(--brown-lighter); border-radius: 4px;">
                            <button type="submit" class="btn btn-success btn-sm" title="Cập nhật tồn kho"><i class="fas fa-save"></i></button>
                        </form>
                        <form method="POST" action="" style="display: inline; margin-inline-start: 5px;">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="variant_id" value="<?php echo $v['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm" title="Xóa" onclick="return confirm('Xóa biến thể này?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php endif; ?>
