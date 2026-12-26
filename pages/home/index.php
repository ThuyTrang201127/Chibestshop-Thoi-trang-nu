<?php require_once __DIR__ . '/../page-guard.php'; ?>

<section class="hero-banner">
    <div class="container">
        <div class="hero-content">
            <h2>Bộ Sưu Tập Mùa Thu 2026</h2>
            <p>Khám phá những mẫu thời trang mới nhất từ ChiBest Original</p>
            <a href="<?php echo base_url('index.php?page=search&is_new=1&sort=newest'); ?>" class="btn btn-primary">
                Mua Ngay <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<section class="container">
    <h2 class="section-title">Danh Mục</h2>
    <div class="categories-grid">
        <?php foreach ($categories as $cat): 
            $icon = $category_icons[$cat['slug']] ?? $default_icon;
        ?>
        <a href="<?php echo base_url('index.php?page=category&slug=' . $cat['slug']); ?>" class="category-card">
            <div class="category-icon">
                <i class="fas <?php echo $icon; ?>"></i>
            </div>
            <h3><?php echo htmlspecialchars($cat['name']); ?></h3>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="container">
    <h2 class="section-title">Sản Phẩm Nổi Bật</h2>
    <div class="products-grid">
        <?php foreach ($featured_products as $product): ?>
            <?php include BASE_PATH . '/layouts/public/product-card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>

<section class="container">
    <h2 class="section-title">Hàng Mới Về</h2>
    <div class="products-grid">
        <?php foreach ($new_products as $product): ?>
            <?php include BASE_PATH . '/layouts/public/product-card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>

<?php if (!empty($sale_products)): ?>
<section class="container">
    <h2 class="section-title">Ưu Đãi Hot</h2>
    <div class="products-grid">
        <?php foreach ($sale_products as $product): ?>
            <?php include BASE_PATH . '/layouts/public/product-card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
