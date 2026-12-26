<?php
require_once __DIR__ . '/../../helpers/database.php';

function customer_register($data) {
    $customer = db_fetch_one(
        "SELECT id
         FROM customers
         WHERE email = ?",
        [$data['email']]
    );
    if ($customer) return ['success' => false, 'message' => 'Email đã được sử dụng!'];

    $hash = password_hash($data['password'], HASH_ALGO, ['cost' => HASH_COST]);
    db_execute(
        "INSERT INTO customers (name, email, password, phone, address, role)
         VALUES (?, ?, ?, ?, ?, 'customer')",
        [$data['name'], $data['email'], $hash, $data['phone'] ?? '', $data['address'] ?? '']
    );
    return ['success' => true, 'message' => 'Đăng ký thành công!'];
}

function customer_login($email, $password) {
    $customer = db_fetch_one(
        "SELECT *
         FROM customers
         WHERE email = ? AND status = 1",
        [$email]
    );

    if ($customer && password_verify($password, $customer['password'])) {
        $_SESSION['customer_id'] = $customer['id'];
        $_SESSION['customer_name'] = $customer['name'];
        $_SESSION['customer_email'] = $customer['email'];
        $_SESSION['customer_role'] = $customer['role'];
        return ['success' => true, 'customer' => $customer];
    }
    return ['success' => false, 'message' => 'Email hoặc mật khẩu không đúng!'];
}

function customer_logout() {
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
}

function customer_get_by_id($id) {
    return db_fetch_one(
        "SELECT *
         FROM customers
         WHERE id = ?",
        [$id]
    );
}

function customer_update($id, $data) {
    return db_execute(
        "UPDATE customers
         SET name = ?, phone = ?, address = ?
         WHERE id = ?",
        [$data['name'], $data['phone'], $data['address'], $id]
    );
}

function customer_create_staff($data) {
    $customer = db_fetch_one(
        "SELECT id
         FROM customers
         WHERE email = ?",
        [$data['email']]
    );
    if ($customer) return ['success' => false, 'message' => 'Email đã tồn tại!'];

    $hash = password_hash($data['password'], HASH_ALGO, ['cost' => HASH_COST]);
    db_execute(
        "INSERT INTO customers (name, email, password, phone, address, role)
         VALUES (?, ?, ?, ?, ?, ?)",
        [$data['name'], $data['email'], $hash, $data['phone'] ?? '', $data['address'] ?? '', $data['role']]
    );
    return ['success' => true, 'message' => 'Tạo nhân viên thành công!'];
}

function customers_get_all($role = null) {
    $sql = "SELECT *
            FROM customers
            WHERE status = 1";
    $params = [];
    if ($role) {
        $sql .= " AND role = ?";
        $params[] = $role;
    }
    $sql .= " ORDER BY created_at DESC";
    return db_fetch_all($sql, $params);
}

function customer_is_logged_in() {
    return isset($_SESSION['customer_id']);
}

function customer_is_admin() {
    return ($_SESSION['customer_role'] ?? '') === 'admin';
}

function customer_is_warehouse_staff() {
    return ($_SESSION['customer_role'] ?? '') === 'warehouse_staff';
}

function customer_can_access_admin() {
    return in_array($_SESSION['customer_role'] ?? '', ['admin', 'warehouse_staff']);
}

function wishlist_is_wished($customerId, $productId) {
    return (bool)db_fetch_one(
        "SELECT id
         FROM wishlists
         WHERE customer_id = ? AND product_id = ?",
        [$customerId, $productId]
    );
}

function wishlist_toggle($customerId, $productId) {
    if (wishlist_is_wished($customerId, $productId)) {
        db_execute(
            "DELETE FROM wishlists
             WHERE customer_id = ? AND product_id = ?",
            [$customerId, $productId]
        );
        return ['success' => true, 'message' => 'Đã bỏ yêu thích!', 'action' => 'remove'];
    }
    db_execute(
        "INSERT INTO wishlists (customer_id, product_id)
         VALUES (?, ?)",
        [$customerId, $productId]
    );
    return ['success' => true, 'message' => 'Đã thêm vào yêu thích!', 'action' => 'add'];
}

function wishlist_get_by_customer($customerId) {
    $sql = "SELECT w.*,
                   p.name,
                   p.slug,
                   p.price,
                   p.sale_price,
                   p.image,
                   p.total_stock,
                   p.total_sold,
                   c.name AS category_name
            FROM wishlists w
            JOIN products p ON w.product_id = p.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE w.customer_id = ? AND p.status = 1
            ORDER BY w.created_at DESC";
    return db_fetch_all($sql, [$customerId]);
}

function wishlist_count_by_customer($customerId) {
    $stmt = db()->prepare(
        "SELECT COUNT(*)
         FROM wishlists
         WHERE customer_id = ?"
    );
    $stmt->execute([$customerId]);
    return $stmt->fetchColumn();
}

function wishlist_clear($customerId) {
    return db_execute(
        "DELETE FROM wishlists
         WHERE customer_id = ?",
        [$customerId]
    );
}

function wishlist_remove($customerId, $productId) {
    $stmt = db()->prepare(
        "DELETE FROM wishlists
         WHERE customer_id = ? AND product_id = ?"
    );
    $stmt->execute([$customerId, $productId]);
    return $stmt->rowCount() > 0;
}
