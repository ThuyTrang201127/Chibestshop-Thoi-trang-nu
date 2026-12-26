<?php require_once dirname(__DIR__, 2) . '/page-guard.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-block-end: 20px;">
    <h1 class="page-title" style="margin: 0;"><i class="fas fa-box"></i> Quản lý Sản phẩm</h1>
    <a href="<?php echo base_url('admin/?page=product-form'); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm sản phẩm
    </a>
</div>

<div class="data-table-container">
    <table class="data-table">
        <thead>
            <tr><th>ID</th><th>Hình ảnh</th><th>Tên sản phẩm</th><th>Danh mục</th><th>Giá</th><th>Tồn kho</th><th>Đã bán</th><th>Trạng thái</th><th>Thao tác</th></tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): 
                $display_price = product_price($p);
            ?>
            <tr>
                <td><?php echo $p['id']; ?></td>
                <td><img src="<?php echo e(product_image($p['image'])); ?>" style="inline-size: 50px; block-size: 50px; object-fit: cover; border-radius: 4px;" onerror="this.src='<?php echo asset('images/placeholder.svg'); ?>'"></td>
                <td><strong><?php echo htmlspecialchars($p['name']); ?></strong><br><small style="color: var(--text-light);"><?php echo $p['slug']; ?></small></td>
                <td><?php echo htmlspecialchars($p['category_name'] ?? '-'); ?></td>
                <td><strong style="color: var(--brown-primary);"><?php echo format_price($display_price); ?></strong><?php if ($p['sale_price']): ?><br><small style="text-decoration: line-through; color: var(--text-light);"><?php echo format_price($p['price']); ?></small><?php endif; ?></td>
                <td><strong style="color: <?php echo $p['total_stock'] < 20 ? 'var(--danger)' : 'var(--success)'; ?>"><?php echo $p['total_stock']; ?></strong></td>
                <td><?php echo $p['total_sold']; ?></td>
                <td>
                    <?php if (!empty($p['is_featured'])): ?><span class="status-badge primary">Nổi bật</span><?php endif; ?>
                    <?php if (!empty($p['is_new'])): ?><span class="status-badge success">Mới</span><?php endif; ?>
                    <?php if (!empty($p['is_sale'])): ?><span class="status-badge danger">Sale</span><?php endif; ?>
                </td>
                <td>
                    <a href="<?php echo base_url('admin/?page=product-form&id=' . $p['id']); ?>" class="btn btn-outline btn-sm" title="Sửa"><i class="fas fa-edit"></i></a>
                    <a href="<?php echo base_url('admin/?page=variants&product_id=' . $p['id']); ?>" class="btn btn-secondary btn-sm" title="Biến thể"><i class="fas fa-layer-group"></i></a>
                    <form method="POST" action="<?php echo base_url('admin/?page=products'); ?>" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>">
                        <button type="submit" class="btn btn-danger btn-sm" title="Xóa" onclick="return confirm('Xóa sản phẩm này?')"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($total_pages > 1): ?>
<div style="margin-block-start: 20px; text-align: center;">
    <?php echo pagination($page, $total_pages, base_url('admin/?page=products')); ?>
</div>
<?php endif; ?>
