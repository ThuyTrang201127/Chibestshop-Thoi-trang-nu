<?php
function admin_variant_counts(array $products) {
    if (!$products) {
        return [];
    }

    $product_ids = array_map(static function ($product) {
        return (int)$product['id'];
    }, $products);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $rows = db_fetch_all(
        "SELECT product_id, COUNT(*) AS variant_count
         FROM product_variants
         WHERE status = 1 AND product_id IN ($placeholders)
         GROUP BY product_id",
        $product_ids
    );

    $counts = array_fill_keys($product_ids, 0);
    foreach ($rows as $row) {
        $counts[$row['product_id']] = (int)$row['variant_count'];
    }

    return $counts;
}
