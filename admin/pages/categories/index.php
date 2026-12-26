<?php require_once dirname(__DIR__, 2) . '/page-guard.php'; ?>
<?php require BASE_PATH . '/layouts/admin/product-options-tabs.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-block-end: 20px;">
    <h1 class="page-title" style="margin: 0;"><i class="fas fa-tags"></i> Quản lý Danh mục</h1>
    <button class="btn btn-primary" onclick="document.getElementById('addModal').style.display='flex'">
        <i class="fas fa-plus"></i> Thêm danh mục
    </button>
</div>

<div class="data-table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Slug</th>
                <th>Mô tả</th>
                <th>Số SP</th>
                <th>Thứ tự</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $c): ?>
            <tr>
                <td><?php echo $c['id']; ?></td>
                <td><strong><?php echo htmlspecialchars($c['name']); ?></strong></td>
                <td><code><?php echo $c['slug']; ?></code></td>
                <td style="font-size: 13px;"><?php echo htmlspecialchars($c['description'] ?? '-'); ?></td>
                <td><?php echo $category_product_counts[$c['id']] ?? 0; ?></td>
                <td><?php echo $c['sort_order']; ?></td>
                <td>
                    <button class="btn btn-outline btn-sm" onclick='openEditModal(<?php echo json_encode($c); ?>)'>
                        <i class="fas fa-edit"></i>
                    </button>
                    <form method="POST" action="" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Xóa danh mục này?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Thêm -->
<div id="addModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="modal-close" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
        <h3 style="margin-block-end: 15px;">Thêm danh mục</h3>
        <form method="POST" action="">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label>Tên danh mục *</label>
                <input type="text" name="name" required style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" rows="3" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></textarea>
            </div>
            <div class="form-group">
                <label>Thứ tự</label>
                <input type="number" name="sort_order" value="0" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Thêm</button>
        </form>
    </div>
</div>

<!-- Modal Sửa -->
<div id="editModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="modal-close" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
        <h3 style="margin-block-end: 15px;">Sửa danh mục</h3>
        <form method="POST" action="">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">
            <div class="form-group">
                <label>Tên danh mục *</label>
                <input type="text" name="name" id="edit_name" required style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" id="edit_description" rows="3" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></textarea>
            </div>
            <div class="form-group">
                <label>Thứ tự</label>
                <input type="number" name="sort_order" id="edit_sort_order" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Cập nhật</button>
        </form>
    </div>
</div>

<script>
function openEditModal(c) {
    document.getElementById('edit_id').value = c.id;
    document.getElementById('edit_name').value = c.name;
    document.getElementById('edit_description').value = c.description || '';
    document.getElementById('edit_sort_order').value = c.sort_order;
    document.getElementById('editModal').style.display = 'flex';
}
</script>
