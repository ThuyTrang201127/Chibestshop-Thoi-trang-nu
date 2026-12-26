<?php require_once dirname(__DIR__, 2) . '/page-guard.php'; ?>

<h1 class="page-title"><i class="fas fa-users"></i> Quản lý Khách hàng (<?php echo count($customers); ?>)</h1>

<div class="data-table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Địa chỉ</th>
                <th>Ngày đăng ký</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $c): ?>
            <tr>
                <td><?php echo $c['id']; ?></td>
                <td><strong><?php echo htmlspecialchars($c['name']); ?></strong></td>
                <td><?php echo htmlspecialchars($c['email']); ?></td>
                <td><?php echo htmlspecialchars($c['phone'] ?? '-'); ?></td>
                <td style="font-size: 13px;"><?php echo htmlspecialchars($c['address'] ?? '-'); ?></td>
                <td style="font-size: 13px;"><?php echo format_date($c['created_at']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
