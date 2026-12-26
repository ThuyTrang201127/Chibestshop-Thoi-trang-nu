<?php require_once dirname(__DIR__, 2) . '/page-guard.php'; ?>
<?php require BASE_PATH . '/layouts/admin/product-options-tabs.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-block-end: 20px;">
    <h1 class="page-title" style="margin: 0;"><i class="fas fa-palette"></i> Quản lý Màu sắc</h1>
    <button class="btn btn-primary" onclick="document.getElementById('addModal').style.display='flex'">
        <i class="fas fa-plus"></i> Thêm màu
    </button>
</div>

<div class="data-table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Màu</th>
                <th>Tên</th>
                <th>Mã Hex</th>
                <th>Thứ tự</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($colors as $c): ?>
            <tr>
                <td><?php echo $c['id']; ?></td>
                <td><span style="display: inline-block; inline-size: 30px; block-size: 30px; background: <?php echo $c['hex_code']; ?>; border: 1px solid #ddd; border-radius: 50%;"></span></td>
                <td><strong><?php echo htmlspecialchars($c['name']); ?></strong></td>
                <td><code><?php echo $c['hex_code']; ?></code></td>
                <td><?php echo $c['sort_order']; ?></td>
                <td>
                    <button class="btn btn-outline btn-sm" onclick='openEdit(<?php echo json_encode($c); ?>)'>
                        <i class="fas fa-edit"></i>
                    </button>
                    <form method="POST" action="" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Xóa?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div id="addModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="modal-close" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
        <h3>Thêm màu</h3>
        <form method="POST" action="">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="add">
            <div class="form-group"><label>Tên màu *</label><input type="text" name="name" required style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <div class="form-group"><label>Mã Hex *</label><input type="color" name="hex_code" required value="#000000" style="inline-size: 100%; block-size: 50px; padding: 5px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <div class="form-group"><label>Thứ tự</label><input type="number" name="sort_order" value="0" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <button type="submit" class="btn btn-primary btn-block">Thêm</button>
        </form>
    </div>
</div>

<div id="editModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="modal-close" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
        <h3>Sửa màu</h3>
        <form method="POST" action="">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="e_id">
            <div class="form-group"><label>Tên màu *</label><input type="text" name="name" id="e_name" required style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <div class="form-group"><label>Mã Hex *</label><input type="color" name="hex_code" id="e_hex" required style="inline-size: 100%; block-size: 50px; padding: 5px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <div class="form-group"><label>Thứ tự</label><input type="number" name="sort_order" id="e_sort" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <button type="submit" class="btn btn-primary btn-block">Cập nhật</button>
        </form>
    </div>
</div>

<script>
function openEdit(c) {
    document.getElementById('e_id').value = c.id;
    document.getElementById('e_name').value = c.name;
    document.getElementById('e_hex').value = c.hex_code;
    document.getElementById('e_sort').value = c.sort_order;
    document.getElementById('editModal').style.display = 'flex';
}
</script>
