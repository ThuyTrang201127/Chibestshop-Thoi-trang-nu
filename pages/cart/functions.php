<?php
require_once __DIR__ . '/../../helpers/database.php';
require_once __DIR__ . '/../products/functions.php';

/**
 * Tìm giỏ đang hoạt động của khách hiện tại hoặc tạo mới nếu chưa có.
 *
 * Khách đã đăng nhập được nhận diện bằng customer_id; khách vãng lai được
 * nhận diện bằng session_id. ID giỏ được lưu vào biến toàn cục $cart_id.
 *
 * @return void
 */
function cart_init() {
    global $cart_id;
    $customerId = $_SESSION['customer_id'] ?? null;
    $sessionId = session_id();

    if ($customerId) {
        $cart = db_fetch_one(
            "SELECT id
             FROM carts
             WHERE customer_id = ? AND status = 'active'
             ORDER BY id DESC
             LIMIT 1",
            [$customerId]
        );
        if ($cart) {
            $cart_id = $cart['id'];
            return;
        }
        db_execute(
            "INSERT INTO carts (customer_id, session_id)
             VALUES (?, ?)",
            [$customerId, $sessionId]
        );
        $cart_id = db()->lastInsertId();
        return;
    }

    $cart = db_fetch_one(
        "SELECT id
         FROM carts
         WHERE session_id = ? AND customer_id IS NULL AND status = 'active'
         ORDER BY id DESC
         LIMIT 1",
        [$sessionId]
    );
    if ($cart) {
        $cart_id = $cart['id'];
        return;
    }

    db_execute(
        "INSERT INTO carts (customer_id, session_id)
         VALUES (NULL, ?)",
        [$sessionId]
    );
    $cart_id = db()->lastInsertId();
}

/**
 * Trả về ID giỏ hiện tại; khởi tạo giỏ trước nếu ID chưa được nạp.
 *
 * @return int|string ID bản ghi giỏ hàng.
 */
function cart_get_id() {
    global $cart_id;
    if (!isset($cart_id)) {
        cart_init();
    }
    return $cart_id;
}

/**
 * Thêm một biến thể sản phẩm vào giỏ hàng hiện tại.
 *
 * Kiểm tra tồn kho trước khi ghi. Nếu biến thể đã có trong giỏ thì cộng
 * số lượng hiện tại; nếu chưa có thì tạo dòng mới và lưu giá tại thời điểm thêm.
 *
 * @param int $productId ID sản phẩm.
 * @param int $variantId ID biến thể (tổ hợp size/màu).
 * @param int $quantity Số lượng muốn thêm, mặc định là 1.
 * @return array Kết quả gồm success và message để action hiển thị cho khách.
 */
function cart_add($productId, $variantId, $quantity = 1) {
    $variant = variant_get_by_id($variantId);
    if (!$variant || $variant['stock'] < $quantity) {
        return ['success' => false, 'message' => 'Không đủ tồn kho!'];
    }

    $cartId = cart_get_id();
    $existing = db_fetch_one(
        "SELECT id, quantity
         FROM cart_items
         WHERE cart_id = ? AND variant_id = ?",
        [$cartId, $variantId]
    );
    if ($existing) {
        $newQuantity = $existing['quantity'] + $quantity;
        if ($newQuantity > $variant['stock']) {
            return ['success' => false, 'message' => 'Vượt quá tồn kho!'];
        }
        db_execute(
            "UPDATE cart_items
             SET quantity = ?
             WHERE id = ?",
            [$newQuantity, $existing['id']]
        );
    } else {
        $price = $variant['base_price'] + $variant['price_adjust'];
        db_execute(
            "INSERT INTO cart_items (cart_id, product_id, variant_id, quantity, unit_price)
             VALUES (?, ?, ?, ?, ?)",
            [$cartId, $productId, $variantId, $quantity, $price]
        );
    }
    return ['success' => true, 'message' => 'Đã thêm vào giỏ hàng!'];
}

/**
 * Lấy các dòng hàng trong giỏ hiện tại kèm thông tin để hiển thị.
 *
 * Kết quả có thông tin biến thể, size, màu và tên/slug/ảnh sản phẩm.
 *
 * @return array Danh sách mặt hàng; trả về mảng rỗng nếu giỏ chưa có hàng.
 */
function cart_get_items() {
    $sql = "SELECT ci.*,
                   pv.sku AS variant_sku,
                   s.name AS size_name,
                   c.name AS color_name,
                   c.hex_code,
                   p.name AS product_name,
                   p.slug AS product_slug,
                   p.image AS product_image
            FROM cart_items ci
            JOIN product_variants pv ON ci.variant_id = pv.id
            JOIN products p ON ci.product_id = p.id
            JOIN sizes s ON pv.size_id = s.id
            JOIN colors c ON pv.color_id = c.id
            WHERE ci.cart_id = ?
            ORDER BY ci.created_at DESC";
    return db_fetch_all($sql, [cart_get_id()]);
}

/**
 * Cập nhật số lượng của một dòng hàng thuộc giỏ hiện tại.
 *
 * Số lượng bằng 0 hoặc âm được hiểu là yêu cầu xóa dòng hàng.
 *
 * @param int $itemId ID dòng hàng trong cart_items.
 * @param int $quantity Số lượng mới.
 * @return bool Kết quả cập nhật hoặc xóa trong cơ sở dữ liệu.
 */
function cart_update_quantity($itemId, $quantity) {
    if ($quantity <= 0) {
        return cart_remove($itemId);
    }
    return db_execute(
        "UPDATE cart_items
         SET quantity = ?
         WHERE id = ? AND cart_id = ?",
        [$quantity, $itemId, cart_get_id()]
    );
}

/**
 * Xóa một dòng hàng, chỉ khi dòng đó thuộc giỏ hiện tại.
 *
 * @param int $itemId ID dòng hàng trong cart_items.
 * @return bool Kết quả thực thi câu lệnh DELETE.
 */
function cart_remove($itemId) {
    return db_execute(
        "DELETE FROM cart_items
         WHERE id = ? AND cart_id = ?",
        [$itemId, cart_get_id()]
    );
}

/**
 * Tính tổng tiền hàng trong giỏ, chưa bao gồm phí vận chuyển.
 *
 * @return string|int|float Tổng unit_price nhân quantity; trả về 0 nếu giỏ trống.
 */
function cart_get_total() {
    $stmt = db()->prepare(
        "SELECT COALESCE(SUM(unit_price * quantity), 0)
         FROM cart_items
         WHERE cart_id = ?"
    );
    $stmt->execute([cart_get_id()]);
    return $stmt->fetchColumn();
}

/**
 * Tính tổng số sản phẩm trong giỏ (cộng quantity của tất cả dòng).
 *
 * @return string|int|float Tổng số lượng; trả về 0 nếu giỏ trống.
 */
function cart_get_total_items() {
    $stmt = db()->prepare(
        "SELECT COALESCE(SUM(quantity), 0)
         FROM cart_items
         WHERE cart_id = ?"
    );
    $stmt->execute([cart_get_id()]);
    return $stmt->fetchColumn();
}

/**
 * Xóa toàn bộ các dòng hàng thuộc giỏ hiện tại.
 *
 * @return bool Kết quả thực thi câu lệnh DELETE.
 */
function cart_clear() {
    $stmt = db()->prepare(
        "DELETE FROM cart_items
         WHERE cart_id = ?"
    );
    return $stmt->execute([cart_get_id()]);
}

/**
 * Kiểm tra giỏ hiện tại có tổng số lượng bằng 0 hay không.
 *
 * @return bool true nếu giỏ trống, ngược lại false.
 */
function cart_is_empty() {
    return cart_get_total_items() == 0;
}

/**
 * Đóng giỏ hiện tại sau khi tạo đơn và mở giỏ mới cho phiên tiếp tục mua sắm.
 *
 * Hàm đổi trạng thái giỏ đang dùng thành converted, sau đó tạo giỏ active mới
 * gắn với khách hàng/phiên hiện tại và cập nhật $cart_id. Tham số $orderId
 * hiện được giữ trong chữ ký hàm nhưng chưa được sử dụng bên trong.
 *
 * @param int $orderId ID đơn hàng vừa tạo.
 * @return void
 */
function cart_convert_to_order($orderId) {
    global $cart_id;
    $stmt = db()->prepare(
        "UPDATE carts
         SET status = 'converted'
         WHERE id = ?"
    );
    $stmt->execute([cart_get_id()]);
    $customerId = $_SESSION['customer_id'] ?? null;
    $sessionId = session_id();
    $stmt = db()->prepare(
        "INSERT INTO carts (customer_id, session_id)
         VALUES (?, ?)"
    );
    $stmt->execute([$customerId, $sessionId]);
    $cart_id = db()->lastInsertId();
}

/**
 * Gộp giỏ vãng lai vào giỏ đang hoạt động của tài khoản sau khi đăng nhập.
 *
 * Nếu tài khoản chưa có giỏ, chuyển quyền sở hữu giỏ khách sang tài khoản.
 * Nếu đã có giỏ tài khoản, cộng số lượng các biến thể trùng nhau, chép các
 * biến thể còn thiếu, xóa giỏ khách cũ và cập nhật ID giỏ hiện tại.
 *
 * @param int $userId ID tài khoản khách hàng vừa đăng nhập.
 * @return void
 */
function cart_merge_guest_cart($userId) {
    global $cart_id;
    $sessionId = session_id();
    $guestCart = db_fetch_one(
        "SELECT id
         FROM carts
         WHERE session_id = ? AND customer_id IS NULL AND status = 'active'
         ORDER BY id DESC
         LIMIT 1",
        [$sessionId]
    );
    if (!$guestCart) return;

    $userCart = db_fetch_one(
        "SELECT id
         FROM carts
         WHERE customer_id = ? AND status = 'active'
         ORDER BY id DESC
         LIMIT 1",
        [$userId]
    );
    if (!$userCart) {
        $stmt = db()->prepare(
            "UPDATE carts
             SET customer_id = ?
             WHERE id = ?"
        );
        $stmt->execute([$userId, $guestCart['id']]);
        $cart_id = $guestCart['id'];
        return;
    }

    $guestItems = db_fetch_all(
        "SELECT *
         FROM cart_items
         WHERE cart_id = ?",
        [$guestCart['id']]
    );
    foreach ($guestItems as $item) {
        $existing = db_fetch_one(
            "SELECT id, quantity
             FROM cart_items
             WHERE cart_id = ? AND variant_id = ?",
            [$userCart['id'], $item['variant_id']]
        );
        if ($existing) {
            $newQuantity = $existing['quantity'] + $item['quantity'];
            db_execute(
                "UPDATE cart_items
                 SET quantity = ?
                 WHERE id = ?",
                [$newQuantity, $existing['id']]
            );
        } else {
            db_execute(
                "INSERT INTO cart_items (cart_id, product_id, variant_id, quantity, unit_price)
                 VALUES (?, ?, ?, ?, ?)",
                [$userCart['id'], $item['product_id'], $item['variant_id'], $item['quantity'], $item['unit_price']]
            );
        }
    }

    $stmt = db()->prepare(
        "DELETE FROM cart_items
         WHERE cart_id = ?"
    );
    $stmt->execute([$guestCart['id']]);
    $stmt = db()->prepare(
        "DELETE FROM carts
         WHERE id = ?"
    );
    $stmt->execute([$guestCart['id']]);
    $cart_id = $userCart['id'];
}
