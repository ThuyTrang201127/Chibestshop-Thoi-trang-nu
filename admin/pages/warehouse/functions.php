<?php
require_once __DIR__ . '/../../../helpers/database.php';

function stock_movement_log($variantId, $productId, $type, $quantity, $referenceType = null, $referenceId = null, $note = null, $createdBy = null) {
    return db_execute(
        "INSERT INTO stock_movements (
            variant_id, product_id, type, quantity,
            reference_type, reference_id, note, created_by
         )
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
        [$variantId, $productId, $type, $quantity, $referenceType, $referenceId, $note, $createdBy]
    );
}

function stock_movements_get_by_variant($variantId, $limit = 50) {
    return db_fetch_all(
        "SELECT sm.*, cu.name AS created_by_name
         FROM stock_movements sm
         LEFT JOIN customers cu ON sm.created_by = cu.id
         WHERE sm.variant_id = ?
         ORDER BY sm.created_at DESC
         LIMIT ?",
        [$variantId, $limit]
    );
}

function stock_movements_get_all($limit = 50, $offset = 0, $filters = []) {
    $sql = "SELECT sm.*,
                   p.name AS product_name,
                   s.name AS size_name,
                   c.name AS color_name,
                   cu.name AS created_by_name
            FROM stock_movements sm
            JOIN product_variants pv ON sm.variant_id = pv.id
            JOIN products p ON sm.product_id = p.id
            JOIN sizes s ON pv.size_id = s.id
            JOIN colors c ON pv.color_id = c.id
            LEFT JOIN customers cu ON sm.created_by = cu.id
            WHERE 1 = 1";
    $params = [];
    if (!empty($filters['type'])) {
        $sql .= " AND sm.type = ?";
        $params[] = $filters['type'];
    }

    if (!empty($filters['product_id'])) {
        $sql .= " AND sm.product_id = ?";
        $params[] = $filters['product_id'];
    }

    if (!empty($filters['date_from'])) {
        $sql .= " AND DATE(sm.created_at) >= ?";
        $params[] = $filters['date_from'];
    }

    if (!empty($filters['date_to'])) {
        $sql .= " AND DATE(sm.created_at) <= ?";
        $params[] = $filters['date_to'];
    }

    $sql .= " ORDER BY sm.created_at DESC
              LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    return db_fetch_all($sql, $params);
}

function stock_get_inventory_summary() {
    $sql = "SELECT p.id AS product_id,
                   p.name AS product_name,
                   p.sku,
                   p.image,
                   SUM(pv.stock) AS total_stock,
                   SUM(pv.sold) AS total_sold,
                   COUNT(pv.id) AS variant_count
            FROM products p
            LEFT JOIN product_variants pv
                ON p.id = pv.product_id AND pv.status = 1
            WHERE p.status = 1
            GROUP BY p.id
            ORDER BY total_stock ASC";
    return db_fetch_all($sql);
}

function stock_manual_stock_in($variantId, $quantity, $note = '') {
    $variant = variant_get_by_id($variantId);
    if (!$variant) return ['success' => false, 'message' => 'Không tìm thấy biến thể!'];
    $db = db();
    try {
        $db->beginTransaction();
        db_execute(
            "UPDATE product_variants
             SET stock = stock + ?
             WHERE id = ?",
            [$quantity, $variantId]
        );
        product_update_total_stock($variant['product_id']);
        stock_movement_log($variantId, $variant['product_id'], 'in', $quantity, 'manual', null, $note, $_SESSION['customer_id'] ?? null);
        $db->commit();
        return ['success' => true, 'message' => 'Nhập kho thành công!'];
    } catch (Exception $e) {
        $db->rollBack();
        return ['success' => false, 'message' => $e->getMessage()];
    }
}
