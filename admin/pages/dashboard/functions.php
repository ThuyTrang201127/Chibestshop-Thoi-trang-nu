<?php
function admin_dashboard_data() {
    $db = db();
    $summary = $db->query(
        "SELECT
            (SELECT COUNT(*) FROM products WHERE status = 1) AS total_products,
            (SELECT COUNT(*) FROM product_variants WHERE status = 1) AS total_variants,
            (SELECT COUNT(*) FROM customers WHERE role = 'customer' AND status = 1) AS total_customers,
            (SELECT COUNT(*) FROM orders) AS total_orders,
            (SELECT COUNT(*) FROM orders WHERE status = 'pending') AS pending_orders,
            (SELECT COALESCE(SUM(final_amount), 0) FROM orders WHERE status IN ('delivered', 'shipping')) AS total_revenue,
            (SELECT COUNT(DISTINCT product_id) FROM product_variants WHERE stock < 20 AND status = 1) AS low_stock_count,
            (SELECT COUNT(DISTINCT product_id) FROM product_variants WHERE stock = 0 AND status = 1) AS out_of_stock"
    )->fetch();
    $summary['recent_orders'] = $db->query(
        "SELECT o.*, c.name AS customer_name
         FROM orders o
         JOIN customers c ON o.customer_id = c.id
         ORDER BY o.created_at DESC
         LIMIT 10"
    )->fetchAll();
    $summary['low_stock_products'] = $db->query(
        "SELECT p.name, p.image, SUM(pv.stock) AS total_stock
         FROM products p
         JOIN product_variants pv ON p.id = pv.product_id AND pv.status = 1
         WHERE p.status = 1
         GROUP BY p.id
         HAVING total_stock < 20
         ORDER BY total_stock ASC
         LIMIT 5"
    )->fetchAll();

    return $summary;
}
