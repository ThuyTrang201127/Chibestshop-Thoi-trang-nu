<?php
function public_routes() {
    return [
        'home' => 'pages/home/index.php',
        'product-detail' => 'pages/product-detail/index.php',
        'category' => 'pages/category/index.php',
        'search' => 'pages/search/index.php',
        'cart' => 'pages/cart/index.php',
        'checkout' => 'pages/checkout/index.php',
        'login' => 'pages/login/index.php',
        'register' => 'pages/register/index.php',
        'account' => 'pages/account/index.php',
    ];
}

function admin_routes() {
    return [
        'dashboard' => 'admin/pages/dashboard/index.php',
        'products' => 'admin/pages/products/index.php',
        'product-form' => 'admin/pages/products/form.php',
        'variants' => 'admin/pages/variants/index.php',
        'categories' => 'admin/pages/categories/index.php',
        'sizes' => 'admin/pages/sizes/index.php',
        'colors' => 'admin/pages/colors/index.php',
        'warehouse' => 'admin/pages/warehouse/index.php',
        'inventory' => 'admin/pages/warehouse/index.php',
        'orders' => 'admin/pages/orders/index.php',
        'order-detail' => 'admin/pages/order-detail/index.php',
        'customers' => 'admin/pages/customers/index.php',
        'staff' => 'admin/pages/staff/index.php',
        'api-get-variants' => 'admin/api-get-variants.php',
        'login' => 'admin/pages/login/index.php',
    ];
}

function resolve_route($name, $type = 'public') {
    $routes = ($type === 'admin') ? admin_routes() : public_routes();
    return isset($routes[$name]) ? BASE_PATH . '/' . $routes[$name] : false;
}

function route_url($name, $params = [], $type = 'public') {
    $url = base_url();
    if ($type === 'admin') $url .= 'admin/';
    $url .= '?page=' . $name;
    if (!empty($params)) $url .= '&' . http_build_query($params);
    return $url;
}
