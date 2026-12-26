<?php
require_once __DIR__ . '/../../helpers/database.php';

function categories_get_all() {
    return db_fetch_all(
        "SELECT *
         FROM categories
         WHERE status = 1
         ORDER BY sort_order ASC, name ASC"
    );
}

function categories_get_main() {
    return db_fetch_all(
        "SELECT *
         FROM categories
         WHERE status = 1 AND (parent_id IS NULL OR parent_id = 0)
         ORDER BY sort_order ASC, name ASC"
    );
}

function category_get_by_slug($slug) {
    return db_fetch_one(
        "SELECT *
         FROM categories
         WHERE slug = ? AND status = 1",
        [$slug]
    );
}

function category_get_by_id($id) {
    return db_fetch_one(
        "SELECT *
         FROM categories
         WHERE id = ? AND status = 1",
        [$id]
    );
}

function category_get_children($parentId) {
    return db_fetch_all(
        "SELECT *
         FROM categories
         WHERE parent_id = ? AND status = 1
         ORDER BY sort_order ASC, name ASC",
        [$parentId]
    );
}

function category_get_product_counts($categoryIds, $includeChildren = false) {
    $categoryIds = array_values(array_unique(array_filter(array_map('intval', $categoryIds), static function ($id) {
        return $id > 0;
    })));
    if (!$categoryIds) {
        return [];
    }

    $categoryParents = array_fill_keys($categoryIds, null);
    $productCategoryIds = $categoryIds;
    if ($includeChildren) {
        $parentPlaceholders = implode(',', array_fill(0, count($categoryIds), '?'));
        $children = db_fetch_all(
            "SELECT id, parent_id FROM categories
             WHERE status = 1 AND parent_id IN ($parentPlaceholders)",
            $categoryIds
        );
        foreach ($children as $child) {
            $childId = (int)$child['id'];
            $categoryParents[$childId] = (int)$child['parent_id'];
            $productCategoryIds[] = $childId;
        }
    }

    $productCategoryIds = array_values(array_unique($productCategoryIds));
    $placeholders = implode(',', array_fill(0, count($productCategoryIds), '?'));
    $rows = db_fetch_all(
        "SELECT category_id, COUNT(*) AS product_count
         FROM products
         WHERE status = 1 AND category_id IN ($placeholders)
         GROUP BY category_id",
        $productCategoryIds
    );

    $counts = array_fill_keys($categoryIds, 0);
    foreach ($rows as $row) {
        $categoryId = (int)$row['category_id'];
        $parentId = $categoryParents[$categoryId] ?? $categoryId;
        $counts[$parentId] += (int)$row['product_count'];
    }

    return $counts;
}
