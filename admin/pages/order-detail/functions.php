<?php
/**
 * Lấy dữ liệu một đơn hàng theo ID để hiển thị trang chi tiết quản trị.
 * Kết quả gồm toàn bộ cột của đơn cùng tên và email khách hàng.
 * @param int $order_id ID đơn hàng cần xem.
 * @return array|false Dữ liệu đơn hàng nếu tìm thấy, ngược lại false.
 */
function admin_order_detail($order_id) {
    return db_fetch_one(
        "SELECT o.*, c.name AS customer_name, c.email AS customer_email
         FROM orders o
         JOIN customers c ON o.customer_id = c.id
         WHERE o.id = ?",
        [$order_id]
    );
}
