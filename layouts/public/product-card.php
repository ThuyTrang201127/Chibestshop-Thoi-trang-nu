<?php
$display_price = product_price($product);
$discount = 0;
if ($product['sale_price'] && $product['sale_price'] < $product['price']) {
    $discount = round(($product['price'] - $product['sale_price']) / $product['price'] * 100);
}

$is_wished = false;
if (customer_is_logged_in()) {
    $is_wished = wishlist_is_wished($_SESSION['customer_id'], $product['id']);
}

// Lấy số sao đánh giá
$avg_rating = round($product['avg_rating'] ?? 0, 1);
$review_count = $product['review_count'] ?? 0;
?>
<div class="product-card">
    <div class="product-image">
        <a href="<?php echo base_url('index.php?page=product-detail&slug=' . $product['slug']); ?>">
            <img src="<?php echo e(product_image($product['image'])); ?>"
                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                 onerror="this.src='<?php echo asset('images/placeholder.svg'); ?>'">
        </a>
        
        <div class="product-badges">
            <?php if ($discount > 0): ?><span class="badge-sale">-<?php echo $discount; ?>%</span><?php endif; ?>
            <?php if (!empty($product['is_new'])): ?><span class="badge-new">NEW</span><?php endif; ?>
        </div>

        <form method="POST" action="<?php echo base_url('index.php'); ?>" class="ajax-wishlist-form" style="position:absolute;inset-block-start:10px;inset-inline-end:10px;z-index:3;margin:0;">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="wishlist_action" value="toggle">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <button type="submit" class="btn-wishlist <?php echo $is_wished ? 'active' : ''; ?>" title="Yêu thích">
                <i class="<?php echo $is_wished ? 'fas' : 'far'; ?> fa-heart"></i>
            </button>
        </form>
    </div>

    <div class="product-info">
        <span class="product-category"><?php echo htmlspecialchars($product['category_name'] ?? ''); ?></span>
        <h3 class="product-name">
            <a href="<?php echo base_url('index.php?page=product-detail&slug=' . $product['slug']); ?>">
                <?php echo htmlspecialchars($product['name']); ?>
            </a>
        </h3>

        <!-- ⭐ PHẦN HIỂN THỊ SAO ĐÁNH GIÁ ⭐ -->
        <?php if ($review_count > 0): ?>
        <div class="product-card-rating">
            <div class="stars-small">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="fas fa-star <?php echo $i <= round($avg_rating) ? 'active' : ''; ?>"></i>
                <?php endfor; ?>
            </div>
            <span class="rating-number"><?php echo $avg_rating; ?></span>
            <span class="rating-count">(<?php echo $review_count; ?>)</span>
        </div>
        <?php endif; ?>
        <!-- KẾT THÚC PHẦN SAO -->

        <div class="product-price">
            <span class="current-price"><?php echo format_price($display_price); ?></span>
            <?php if ($product['sale_price']): ?>
                <span class="original-price"><?php echo format_price($product['price']); ?></span>
            <?php endif; ?>
        </div>
        <div class="product-meta">
            <span><i class="fas fa-shopping-bag"></i> Đã bán <?php echo $product['total_sold']; ?></span>
            <span><i class="fas fa-box"></i> Còn <?php echo $product['total_stock']; ?></span>
        </div>
        
        <a href="<?php echo base_url('index.php?page=product-detail&slug=' . $product['slug']); ?>" 
           class="btn btn-primary btn-block" style="margin-block-start:auto;">
            <i class="fas fa-eye"></i> Xem chi tiết
        </a>
    </div>
</div>