<?php
require_once __DIR__ . '/../../helpers/database.php';

/**
 * Lấy danh sách đánh giá mới nhất của một sản phẩm.
 *
 * @param int $productId ID sản phẩm cần lấy đánh giá.
 * @param int $limit Số đánh giá tối đa cần trả về, mặc định là 10.
 * @return array Danh sách đánh giá, kèm tên và ảnh đại diện của khách hàng.
 */
function reviews_get_by_product($productId, $limit = 10) {
    return db_fetch_all(
        "SELECT r.*, c.name AS customer_name, c.avatar
         FROM reviews r
         JOIN customers c ON r.customer_id = c.id
         WHERE r.product_id = ?
         ORDER BY r.created_at DESC
         LIMIT ?",
        [$productId, $limit]
    );
}

/**
 * Tính điểm trung bình và đếm tổng số đánh giá của sản phẩm.
 *
 * @param int $productId ID sản phẩm cần thống kê.
 * @return array Một dòng kết quả gồm avg_rating và total.
 */
function reviews_get_average_rating($productId) {
    $stmt = db()->prepare(
        "SELECT AVG(rating) AS avg_rating, COUNT(*) AS total
         FROM reviews
         WHERE product_id = ?"
    );
    $stmt->execute([$productId]);
    return $stmt->fetch();
}

/**
 * Thêm đánh giá mới vào cơ sở dữ liệu.
 *
 * @param int $productId ID sản phẩm được đánh giá.
 * @param int $customerId ID khách hàng gửi đánh giá.
 * @param int $rating Điểm đánh giá từ 1 đến 5 (việc kiểm tra được thực hiện ở action).
 * @param string $comment Nội dung nhận xét.
 * @return bool Kết quả thực thi câu lệnh INSERT.
 */
function review_add($productId, $customerId, $rating, $comment) {
    return db_execute(
        "INSERT INTO reviews (product_id, customer_id, rating, comment)
         VALUES (?, ?, ?, ?)",
        [$productId, $customerId, $rating, $comment]
    );
}
