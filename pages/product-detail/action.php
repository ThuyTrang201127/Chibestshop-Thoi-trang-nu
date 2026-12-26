<?php
require_once __DIR__ . '/../page-guard.php';
require_once __DIR__ . '/functions.php';

// Đọc slug từ URL rồi tìm sản phẩm; nếu không có kết quả thì báo lỗi và về trang chủ.
$slug = $_GET['slug'] ?? '';
$product = product_get_by_slug($slug);
if (!$product) {
    set_flash('error', 'Sản phẩm không tồn tại!');
    redirect(base_url());
}

// Ghi nhận lượt xem và nạp dữ liệu cần để giao diện hiển thị lựa chọn mua hàng.
product_increment_view($product['id']);
$all_variants = variants_get_by_product($product['id']);
$available_sizes = variants_get_available_sizes($product['id']);
$is_accessory = ($product['category_slug'] ?? '') === 'phu-kien';
$related = products_get_related($product['category_id'], $product['id'], 4);

// Giải mã danh sách ảnh phụ, bỏ dữ liệu không hợp lệ, thêm ảnh chính và luôn đủ 4 ảnh.
$images = json_decode((string)($product['images'] ?? ''), true);
if (!is_array($images)) {
    $images = [];
}
$images = array_values(array_filter($images, static function ($image) {
    return is_string($image) && $image !== '';
}));
array_unshift($images, $product['image']);
$images = array_slice(array_unique($images), 0, 4);
while (count($images) < 4) {
    $images[] = $product['image'];
}

$reviews = reviews_get_by_product($product['id']);
$is_logged_in = customer_is_logged_in();
$avg_rating = reviews_get_average_rating($product['id']);
$avg_score = round((float)($avg_rating['avg_rating'] ?? 0), 1);
$total_reviews = (int)($avg_rating['total'] ?? 0);

// Chỉ xử lý phần này khi form đánh giá được gửi bằng POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    // Chặn khách chưa đăng nhập và chuyển họ sang trang đăng nhập.
    if (!customer_is_logged_in()) {
        set_flash('error', 'Vui lòng đăng nhập để đánh giá!');
        redirect(base_url('index.php?page=login'));
    }

    // Ép điểm về số nguyên, bỏ khoảng trắng ở nhận xét và kiểm tra dữ liệu bắt buộc.
    $rating = (int)($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');
    if ($rating < 1 || $rating > 5 || $comment === '') {
        set_flash('error', 'Vui lòng chọn số sao và nhập nội dung đánh giá!');
        redirect(base_url('index.php?page=product-detail&slug=' . rawurlencode($slug) . '#review-form'));
    }

    // Lưu đánh giá gắn với sản phẩm và tài khoản hiện tại, sau đó quay về danh sách đánh giá.
    review_add($product['id'], $_SESSION['customer_id'], $rating, $comment);
    set_flash('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
    redirect(base_url('index.php?page=product-detail&slug=' . rawurlencode($slug) . '#reviews'));
}

// Tính phần trăm giảm giá khi giá khuyến mãi hợp lệ và chuẩn bị dữ liệu trang.
$discount = 0;
if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']) {
    $discount = round(($product['price'] - $product['sale_price']) / $product['price'] * 100);
}
$page_title = $product['name'] . ' - ChiBestShop';
$page_description = $product['short_description'] ?? $product['name'];
$display_price = product_price($product);
