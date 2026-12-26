<?php
/**
 * Đếm tổng số đơn theo từng trạng thái trong hệ thống.
 *
 * Dùng để tính số đơn đang xử lý, lịch sử đơn và tổng đơn trên trang quản trị.
 *
 * @return array Mảng gồm statuses (số lượng theo từng trạng thái) và total.
 */
function admin_order_status_counts() {
    $counts = [];
    $total = 0;
    $rows = db()->query(
        "SELECT status, COUNT(*) AS order_count
         FROM orders
         GROUP BY status"
    )->fetchAll();

    foreach ($rows as $row) {
        $counts[$row['status']] = (int)$row['order_count'];
        $total += (int)$row['order_count'];
    }

    return ['statuses' => $counts, 'total' => $total];
}
