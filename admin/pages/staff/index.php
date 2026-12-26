<?php require_once dirname(__DIR__, 2) . '/page-guard.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1 class="page-title" style="margin: 0;"><i class="fas fa-user-shield"></i> Quản lý Nhân viên</h1>
    <button class="btn btn-primary" onclick="document.getElementById('addModal').style.display='flex'">
        <i class="fas fa-user-plus"></i> Thêm nhân viên
    </button>
</div>

<div class="data-table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Vai trò</th>
                <th>Ngày tạo</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($staff_list as $s): ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><strong><?php echo htmlspecialchars($s['name']); ?></strong></td>
                <td><?php echo htmlspecialchars($s['email']); ?></td>
                <td><?php echo htmlspecialchars($s['phone'] ?? '-'); ?></td>
                <td>
                    <span class="status-badge <?php echo $s['role'] === 'admin' ? 'danger' : 'primary'; ?>">
                        <?php echo $s['role'] === 'admin' ? '👑 Admin' : '👷 Nhân viên kho'; ?>
                    </span>
                </td>
                <td style="font-size: 13px;"><?php echo format_date($s['created_at']); ?></td>
                <td>
                    <?php if ($s['role'] !== 'admin'): ?>
                    <form method="POST" action="" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Xóa nhân viên này?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                    <?php else: ?>
                    <span style="color: var(--text-light); font-size: 12px;">(không thể xóa)</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div id="addModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="modal-close" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
        <h3>Thêm nhân viên</h3>
        <form method="POST" action="">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="create">
            <div class="form-group"><label>Họ tên *</label><input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <div class="form-group"><label>Email *</label><input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <div class="form-group"><label>Mật khẩu *</label><input type="password" name="password" required minlength="6" style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <div class="form-group"><label>SĐT</label><input type="tel" name="phone" style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></div>
            <div class="form-group"><label>Địa chỉ</label><textarea name="address" rows="2" style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></textarea></div>
            <div class="form-group">
                <label>Vai trò *</label>
                <select name="role" required style="width: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
                    <option value="warehouse_staff">👷 Nhân viên kho</option>
                    <option value="admin"> Admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Tạo nhân viên</button>
        </form>
    </div>
</div>
