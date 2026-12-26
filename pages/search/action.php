<?php
require_once __DIR__ . '/../page-guard.php';
require_once __DIR__ . '/../products/functions.php';

$search_query = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
$page = max(1, (int)($_GET['p'] ?? 1));
$limit = PRODUCTS_PER_PAGE;
$offset = ($page - 1) * $limit;

$conditions = [];
if (!empty($search_query)) $conditions['search'] = $search_query;
if (is_string($_GET['sort'] ?? null) && $_GET['sort'] !== '') $conditions['sort'] = $_GET['sort'];
if (isset($_GET['is_sale']) && $_GET['is_sale'] == 1) $conditions['is_sale'] = true;
if (isset($_GET['is_new']) && $_GET['is_new'] == 1) $conditions['is_new'] = true;

$products = products_get_all($limit, $offset, $conditions);
$total = products_count($conditions);
$total_pages = (int)ceil($total / $limit);

$query_params = $_GET;
unset($query_params['page'], $query_params['p']);
$query_string = http_build_query(array_filter($query_params));
$pagination_base = base_url('index.php?page=search');
if ($query_string !== '') {
    $pagination_base .= '&' . $query_string;
}
$page_title = 'Tìm kiếm' . (!empty($search_query) ? ': ' . $search_query : '') . ' - ChiBestShop';
$show_sale = isset($_GET['is_sale']) && $_GET['is_sale'] == 1;
$show_new = isset($_GET['is_new']) && $_GET['is_new'] == 1;
