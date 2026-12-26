<?php require_once dirname(__DIR__, 2) . '/page-guard.php'; ?>
<?php require BASE_PATH . '/layouts/admin/product-options-tabs.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1 class="page-title" style="margin: 0;"><i class="fas fa-ruler"></i> Quản lý Kích cỡ</h1>
    <button class="btn btn-primary" onclick="document.getElementById('addModal').style.display='flex'">
        <i class="fas fa-plus"></i> Thêm size
    </button>
</div>

<div class="data-table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Nhãn</th>
                <th>Thứ tự</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sizes as $s): ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><strong><?php echo htmlspecialchars($s['name']); ?></strong></td>
                <td><?php echo htmlspecialchars($s['label']); ?></td>
                <td><?php echo $s['sort_order']; ?></td>
                <td>
                    <button class="btn btn-outline btn-sm" onclick='openEdit(<?php echo json_encode($s); ?>)'>
                        <i class="fas fa-edit"></i>
                    </button>
                    <form method="POST" action="" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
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
        <h3>Thêm size</h3>
        <form method="POST" action="">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="add">
            <div class="form-group"><label>Tên (VD: S, M, L) *</label><input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <div class="form-group"><label>Nhãn đầy đủ *</label><input type="text" name="label" required style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <div class="form-group"><label>Thứ tự</label><input type="number" name="sort_order" value="0" style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <button type="submit" class="btn btn-primary btn-block">Thêm</button>
        </form>
    </div>
</div>

<div id="editModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="modal-close" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
        <h3>Sửa size</h3>
        <form method="POST" action="">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="e_id">
            <div class="form-group"><label>Tên *</label><input type="text" name="name" id="e_name" required style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <div class="form-group"><label>Nhãn đầy đủ *</label><input type="text" name="label" id="e_label" required style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <div class="form-group"><label>Thứ tự</label><input type="number" name="sort_order" id="e_sort" style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <button type="submit" class="btn btn-primary btn-block">Cập nhật</button>
        </form>
    </div>
</div>

<script>
function openEdit(s) {
    document.getElementById('e_id').value = s.id;
    document.getElementById('e_name').value = s.name;
    document.getElementById('e_label').value = s.label;
    document.getElementById('e_sort').value = s.sort_order;
    document.getElementById('editModal').style.display = 'flex';
}
</script>
