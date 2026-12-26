<?php require_once __DIR__ . '/../page-guard.php'; ?>

<div class="container page-container">
    <h1 class="page-title">
        <?php if (!empty($search_query)): ?>
            Kết quả tìm kiếm cho "<?php echo htmlspecialchars($search_query); ?>"
        <?php elseif ($show_sale): ?>
            Sản phẩm đang Sale
        <?php elseif ($show_new): ?>
            Hàng mới về
        <?php else: ?>
            Tất cả sản phẩm
        <?php endif; ?>
    </h1>
    
    <p style="color: var(--text-light); margin-block-end: 20px;">Tìm thấy <?php echo $total; ?> sản phẩm</p>
    
    <?php if (empty($products)): ?>
        <div class="empty-cart">
            <i class="fas fa-search"></i>
            <h2>Không tìm thấy sản phẩm</h2>
            <p>Thử tìm kiếm với từ khóa khác nhé!</p>
        </div>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <?php include BASE_PATH . '/layouts/public/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
        
        <?php echo pagination($page, $total_pages, $pagination_base, 'p'); ?>
    <?php endif; ?>
</div>
