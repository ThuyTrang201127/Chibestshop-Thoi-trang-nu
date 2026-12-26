<?php
require_once __DIR__ . '/../../helpers/database.php';
require_once __DIR__ . '/../products/functions.php';

/**
 * Tạo đơn hàng từ các mặt hàng trong giỏ và trừ tồn kho tương ứng.
 *
 * Toàn bộ thao tác được đặt trong transaction: tạo đơn, tạo từng dòng chi tiết,
 * giảm tồn kho rồi commit. Nếu có lỗi, transaction rollback để tránh lưu một
 * phần đơn hàng. Phí giao hàng được miễn từ 500.000 trở lên, nếu không là 30.000.
 *
 * @param int $customerId ID khách hàng đặt đơn.
 * @param array $items Các mặt hàng trong giỏ, gồm sản phẩm, biến thể, giá và số lượng.
 * @param array $shippingInfo Thông tin người nhận, địa chỉ, điện thoại,
 *        phương thức thanh toán và ghi chú.
 * @return array Khi thành công có success, order_code, order_id; khi lỗi có success
 *        false và message mô tả lỗi.
 */
function order_create_from_cart($customerId, $items, $shippingInfo) {
    $db = db();
    try {
        $db->beginTransaction();
        $code = 'CB' . date('YmdHis') . rand(100, 999);
        $total = 0;
        foreach ($items as $item) $total += $item['unit_price'] * $item['quantity'];
        $shippingFee = $total >= 500000 ? 0 : 30000;
        $final = $total + $shippingFee;

        $sql = "INSERT INTO orders (
                    order_code, customer_id, total_amount, shipping_fee, final_amount,
                    status, payment_method, payment_status, shipping_address,
                    shipping_phone, shipping_name, note
                )
                VALUES (?, ?, ?, ?, ?, 'pending', ?, 'unpaid', ?, ?, ?, ?)";
        db_execute($sql, [
            $code,
            $customerId,
            $total,
            $shippingFee,
            $final,
            $shippingInfo['payment_method'],
            $shippingInfo['address'],
            $shippingInfo['phone'],
            $shippingInfo['name'],
            $shippingInfo['note'] ?? ''
        ]);
        $orderId = $db->lastInsertId();

        // Lưu ảnh chụp thông tin từng mặt hàng vào đơn và trừ tồn kho tương ứng.
        foreach ($items as $item) {
            $subtotal = $item['unit_price'] * $item['quantity'];
            $sql = "INSERT INTO order_items (
                        order_id, product_id, variant_id, product_name, size_name,
                        color_name, product_image, unit_price, quantity, subtotal
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            db_execute($sql, [
                $orderId,
                $item['product_id'],
                $item['variant_id'],
                $item['product_name'],
                $item['size_name'],
                $item['color_name'],
                $item['product_image'],
                $item['unit_price'],
                $item['quantity'],
                $subtotal
            ]);
            variant_decrease_stock($item['variant_id'], $item['quantity']);
        }

        $db->commit();
        return ['success' => true, 'order_code' => $code, 'order_id' => $orderId];
    } catch (Exception $e) {
        $db->rollBack();
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

/**
 * Lấy các đơn của một khách hàng theo thứ tự mới nhất, có phân trang.
 *
 * @param int $customerId ID khách hàng sở hữu đơn.
 * @param int $limit Số đơn tối đa trả về, mặc định 20.
 * @param int $offset Số đơn bỏ qua trước khi lấy kết quả.
 * @return array Danh sách đơn hàng.
 */
function orders_get_user($customerId, $limit = 20, $offset = 0) {
    return db_fetch_all(
        "SELECT *
         FROM orders
         WHERE customer_id = ?
         ORDER BY created_at DESC
         LIMIT ? OFFSET ?",
        [$customerId, $limit, $offset]
    );
}

/**
 * Lấy các dòng sản phẩm thuộc một đơn hàng.
 *
 * @param int $orderId ID đơn hàng.
 * @return array Danh sách mặt hàng đã lưu trong đơn.
 */
function order_get_items($orderId) {
    return db_fetch_all(
        "SELECT *
         FROM order_items
         WHERE order_id = ?",
        [$orderId]
    );
}

/**
 * Tìm một đơn hàng bằng mã đơn và kèm tên/email khách hàng.
 *
 * @param string $code Mã đơn hàng hiển thị cho khách.
 * @return array|false Dữ liệu đơn hàng nếu tìm thấy, ngược lại false.
 */
function order_get_by_code($code) {
    $sql = "SELECT o.*,
                   c.name AS customer_name,
                   c.email AS customer_email
            FROM orders o
            JOIN customers c ON o.customer_id = c.id
            WHERE o.order_code = ?";
    return db_fetch_one($sql, [$code]);
}

/**
 * Lấy danh sách đơn hàng cho trang quản trị, có thể lọc trạng thái và phân trang.
 *
 * $status nhận một chuỗi để lọc một trạng thái, một mảng chuỗi để lọc nhiều
 * trạng thái, hoặc null để không lọc trạng thái.
 *
 * @param int $limit Số đơn tối đa trả về.
 * @param int $offset Số đơn bỏ qua trước khi lấy kết quả.
 * @param string|array|null $status Trạng thái đơn cần lọc.
 * @return array Danh sách đơn kèm tên và email khách hàng.
 */
function orders_get_all($limit = 20, $offset = 0, $status = null) {
    $sql = "SELECT o.*,
                   c.name AS customer_name,
                   c.email AS customer_email
            FROM orders o
            JOIN customers c ON o.customer_id = c.id
            WHERE 1 = 1";
    $params = [];
    if (is_array($status)) {
        $statuses = array_values(array_filter($status, 'is_string'));
        if ($statuses) {
            $sql .= " AND o.status IN (" . implode(',', array_fill(0, count($statuses), '?')) . ")";
            $params = array_merge($params, $statuses);
        }
    } elseif ($status) {
        $sql .= " AND o.status = ?";
        $params[] = $status;
    }
    $sql .= " ORDER BY o.created_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    return db_fetch_all($sql, $params);
}

/**
 * Cập nhật trạng thái của một đơn hàng theo ID.
 *
 * Hàm thực thi câu lệnh cập nhật; danh sách trạng thái hợp lệ cần được kiểm tra
 * ở nơi gọi hàm trước khi cập nhật.
 *
 * @param int $orderId ID đơn hàng cần cập nhật.
 * @param string $status Trạng thái mới.
 * @return bool Kết quả thực thi câu lệnh UPDATE.
 */
function order_update_status($orderId, $status) {
    return db_execute(
        "UPDATE orders
         SET status = ?
         WHERE id = ?",
        [$status, $orderId]
    );
}
