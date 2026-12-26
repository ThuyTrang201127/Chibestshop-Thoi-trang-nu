<?php
require_once __DIR__ . '/../page-guard.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../products/functions.php';

$slug = $_GET['slug'] ?? '';
$category = category_get_by_slug($slug);
if (!$category) {
    set_flash('error', 'Danh mục không tồn tại!');
    redirect(base_url());
}

$page = max(1, (int)($_GET['p'] ?? 1));
$limit = PRODUCTS_PER_PAGE;
$offset = ($page - 1) * $limit;
$subcategories = category_get_children($category['id']);
$normalizeIds = static function ($value) {
    if (!is_array($value)) $value = [$value];
    return array_values(array_unique(array_filter(array_map('intval', $value), static function ($id) {
        return $id > 0;
    })));
};

$categoryIds = [(int)$category['id']];
foreach ($subcategories as $subcategory) {
    $categoryIds[] = (int)$subcategory['id'];
}

$validSubcategoryIds = array_map(static function ($subcategory) {
    return (int)$subcategory['id'];
}, $subcategories);
$selectedSubcategoryIds = array_values(array_intersect(
    $normalizeIds($_GET['subcategory'] ?? []),
    $validSubcategoryIds
));
$productCategoryIds = $selectedSubcategoryIds ?: $categoryIds;
$filterOptions = products_get_category_filter_options($productCategoryIds);
$showSizeFilter = ($category['slug'] ?? '') !== 'phu-kien';
$validSizeIds = array_map(static function ($size) {
    return (int)$size['id'];
}, $filterOptions['sizes']);
$validColorIds = array_map(static function ($color) {
    return (int)$color['id'];
}, $filterOptions['colors']);
$selectedSizeIds = $showSizeFilter
    ? array_values(array_intersect($normalizeIds($_GET['size'] ?? []), $validSizeIds))
    : [];
$selectedColorIds = array_values(array_intersect($normalizeIds($_GET['color'] ?? []), $validColorIds));

$conditions = ['category_ids' => $productCategoryIds];
$priceMin = isset($_GET['price_min']) && is_numeric($_GET['price_min']) && (float)$_GET['price_min'] >= 0
    ? (float)$_GET['price_min'] : '';
$priceMax = isset($_GET['price_max']) && is_numeric($_GET['price_max']) && (float)$_GET['price_max'] >= 0
    ? (float)$_GET['price_max'] : '';
if ($priceMin !== '') $conditions['price_min'] = $priceMin;
if ($priceMax !== '') $conditions['price_max'] = $priceMax;
if ($selectedSizeIds) $conditions['size_ids'] = $selectedSizeIds;
if ($selectedColorIds) $conditions['color_ids'] = $selectedColorIds;

$sort = $_GET['sort'] ?? '';
if (in_array($sort, ['newest', 'price_asc', 'price_desc', 'best_seller'], true)) {
    $conditions['sort'] = $sort;
} else {
    $sort = '';
}

$products = products_get_all($limit, $offset, $conditions);
$total = products_count($conditions);
$total_pages = (int)ceil($total / $limit);
$paginationParams = ['slug' => $slug];
if ($selectedSubcategoryIds) $paginationParams['subcategory'] = $selectedSubcategoryIds;
if ($priceMin !== '') $paginationParams['price_min'] = $priceMin;
if ($priceMax !== '') $paginationParams['price_max'] = $priceMax;
if ($selectedSizeIds) $paginationParams['size'] = $selectedSizeIds;
if ($selectedColorIds) $paginationParams['color'] = $selectedColorIds;
if ($sort !== '') $paginationParams['sort'] = $sort;

$page_title = $category['name'] . ' - ChiBestShop';
