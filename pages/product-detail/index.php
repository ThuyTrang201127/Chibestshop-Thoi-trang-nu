<?php require_once __DIR__ . '/../page-guard.php'; ?>

<div class="container page-container">
    <!-- Đường dẫn điều hướng và khu vực ảnh/giá/thông tin sản phẩm. -->
    <nav class="breadcrumb">
        <a href="<?php echo base_url(); ?>">Trang chủ</a> /
        <a href="<?php echo base_url('index.php?page=category&slug=' . rawurlencode($product['category_slug'] ?? '')); ?>">
            <?php echo htmlspecialchars($product['category_name'] ?? 'Sản phẩm'); ?>
        </a> /
        <span><?php echo htmlspecialchars($product['name']); ?></span>
    </nav>

    <div class="product-detail-wrapper">
        <div class="product-gallery">
            <div class="main-image-container">
                <img id="mainProductImage"
                     src="<?php echo e(product_image($images[0])); ?>"
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     onerror="this.src='<?php echo asset('images/placeholder.svg'); ?>'">
                <?php if ($discount > 0): ?>
                    <span class="badge-sale-large">-<?php echo $discount; ?>%</span>
                <?php endif; ?>
            </div>
            <div class="thumbnail-list" aria-label="Ảnh sản phẩm">
                <?php foreach ($images as $index => $image): ?>
                    <button type="button" class="thumbnail-button <?php echo $index === 0 ? 'active' : ''; ?>"
                            data-image="<?php echo e(product_image($image)); ?>"
                            aria-label="Xem ảnh <?php echo $index + 1; ?>"
                            aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                        <img src="<?php echo e(product_image($image)); ?>"
                             class="thumb-img" alt="Ảnh <?php echo $index + 1; ?>"
                             onerror="this.src='<?php echo asset('images/placeholder.svg'); ?>'">
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="product-info-detail">
            <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>

            <div class="product-rating-summary">
                <div class="stars" aria-label="<?php echo $avg_score; ?> trên 5 sao">
                    <?php for ($star = 1; $star <= 5; $star++): ?>
                        <i class="fas fa-star <?php echo $star <= round($avg_score) ? 'active' : ''; ?>"></i>
                    <?php endfor; ?>
                </div>
                <span class="rating-text"><?php echo number_format($avg_score, 1); ?>/5</span>
                <a class="review-count" href="#reviews">(<?php echo $total_reviews; ?> đánh giá)</a>
                <span class="divider">|</span>
                <span><i class="fas fa-eye"></i> <?php echo (int)$product['view_count']; ?> lượt xem</span>
                <span class="divider">|</span>
                <span><i class="fas fa-shopping-bag"></i> Đã bán <?php echo (int)$product['total_sold']; ?></span>
            </div>

            <div class="product-price-detail">
                <span class="current-price"><?php echo format_price($display_price); ?></span>
                <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']): ?>
                    <span class="original-price"><?php echo format_price($product['price']); ?></span>
                    <span class="discount-percent">Tiết kiệm <?php echo format_price($product['price'] - $product['sale_price']); ?></span>
                <?php endif; ?>
            </div>

            <?php if (!empty($product['short_description'])): ?>
                <div class="product-description">
                    <p><?php echo nl2br(htmlspecialchars($product['short_description'])); ?></p>
                </div>
            <?php endif; ?>

            <form id="variant-form" method="POST"
                  action="<?php echo base_url('index.php?page=cart'); ?>"
                  data-checkout-url="<?php echo base_url('index.php?page=checkout'); ?>"
                  data-hide-size="<?php echo $is_accessory ? 'true' : 'false'; ?>"
                  data-default-size-id="<?php echo $is_accessory && !empty($available_sizes) ? (int)$available_sizes[0]['id'] : ''; ?>">
                <!-- JavaScript dùng các ID này để xác định biến thể được chọn khi thêm giỏ. -->
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                <input type="hidden" name="variant_id" id="selected_variant_id" value="">

                <div class="variant-group" <?php echo $is_accessory ? 'hidden' : ''; ?>>
                    <label><i class="fas fa-ruler"></i> Chọn size:</label>
                    <div class="variant-options" id="size-options">
                        <?php foreach ($available_sizes as $size): ?>
                            <button type="button" class="variant-btn size-btn"
                                    data-size-id="<?php echo (int)$size['id']; ?>"
                                    data-size-name="<?php echo htmlspecialchars($size['name'], ENT_QUOTES); ?>">
                                <?php echo htmlspecialchars($size['name']); ?>
                            </button>
                        <?php endforeach; ?>
                        <?php if (empty($available_sizes)): ?>
                            <span class="text-muted">Sản phẩm hiện đã hết hàng.</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="variant-group">
                    <label><i class="fas fa-palette"></i> Chọn màu:</label>
                    <div class="variant-options" id="color-options">
                        <p style="color:var(--text-light);font-size:13px;"><?php echo $is_accessory ? 'Đang tải màu...' : 'Vui lòng chọn size trước'; ?></p>
                    </div>
                </div>

                <div class="variant-group">
                    <label for="qty"><i class="fas fa-sort-numeric-up"></i> Số lượng:</label>
                    <div class="qty-control">
                        <button type="button" class="qty-btn minus" aria-label="Giảm số lượng">-</button>
                        <input type="number" id="qty" name="quantity" value="1" min="1" max="99">
                        <button type="button" class="qty-btn plus" aria-label="Tăng số lượng">+</button>
                    </div>
                    <span id="stock-info" style="margin-inline-start:15px;color:var(--text-light);font-size:13px;"></span>
                </div>

                <div class="product-actions-detail">
                    <button type="submit" class="btn btn-primary btn-add-cart-detail" id="btn-add-cart" disabled>
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                    <button type="button" class="btn btn-secondary" id="btn-buy-now" disabled>
                        <i class="fas fa-bolt"></i> Mua ngay
                    </button>
                </div>
            </form>

            <div class="product-extra-info">
                <div class="info-item"><i class="fas fa-truck"></i><div><strong>Free ship</strong><p>Đơn hàng từ 500.000₫</p></div></div>
                <div class="info-item"><i class="fas fa-undo"></i><div><strong>Đổi trả 7 ngày</strong><p>Trong trường hợp lỗi từ NSX</p></div></div>
                <div class="info-item"><i class="fas fa-shield-alt"></i><div><strong>Chính hãng 100%</strong><p>ChiBest Original</p></div></div>
            </div>
        </div>
    </div>

    <!-- Mô tả, thông tin chất liệu và bảng size (nếu sản phẩm không phải phụ kiện). -->
    <section class="product-description-section">
        <h2 class="section-title">Mô tả chi tiết</h2>
        <div class="description-content">
            <?php if (!empty($product['description'])): ?>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            <?php else: ?>
                <p>Thông tin chi tiết sản phẩm đang được cập nhật.</p>
            <?php endif; ?>
            <p>
                <?php echo htmlspecialchars($product['material'] ?? 'Vui lòng liên hệ cửa hàng để biết thêm thông tin.'); ?>
            </p>
            <?php if (!$is_accessory): ?>
                <h3>Bảng số đo tham khảo (cm)</h3>
                <div class="size-chart-wrapper">
                    <table>
                        <thead><tr><th>Size</th><th>Vòng ngực</th><th>Vòng eo</th><th>Vòng hông</th></tr></thead>
                        <tbody>
                            <tr><td>S</td><td>82–86</td><td>64–68</td><td>88–92</td></tr>
                            <tr><td>M</td><td>86–90</td><td>68–72</td><td>92–96</td></tr>
                            <tr><td>L</td><td>90–94</td><td>72–76</td><td>96–100</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="size-chart-note">Số đo mang tính tham khảo; vui lòng xem mô tả hoặc liên hệ shop để được tư vấn theo từng sản phẩm.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Hiển thị các đánh giá hiện có và biểu mẫu gửi đánh giá của khách hàng. -->
    <section class="product-reviews-section" id="reviews">
        <h2 class="section-title">Đánh giá sản phẩm</h2>
        <div class="review-summary">
            <div class="review-score">
                <span class="big-score"><?php echo number_format($avg_score, 1); ?></span>
                <div class="stars">
                    <?php for ($star = 1; $star <= 5; $star++): ?>
                        <i class="fas fa-star <?php echo $star <= round($avg_score) ? 'active' : ''; ?>"></i>
                    <?php endfor; ?>
                </div>
                <span><?php echo $total_reviews; ?> đánh giá</span>
            </div>
        </div>

        <div class="review-list">
            <?php if (empty($reviews)): ?>
                <p>Chưa có đánh giá nào. Hãy là người đầu tiên chia sẻ cảm nhận!</p>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <article class="review-item">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <i class="fas fa-user-circle" aria-hidden="true"></i>
                                <strong><?php echo htmlspecialchars($review['customer_name']); ?></strong>
                            </div>
                            <time class="review-date" datetime="<?php echo htmlspecialchars($review['created_at']); ?>">
                                <?php echo format_date($review['created_at']); ?>
                            </time>
                        </div>
                        <div class="review-stars" aria-label="<?php echo (int)$review['rating']; ?> trên 5 sao">
                            <?php for ($star = 1; $star <= 5; $star++): ?>
                                <i class="fas fa-star <?php echo $star <= (int)$review['rating'] ? 'active' : ''; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="review-comment"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="review-form-container" id="review-form">
            <?php if ($is_logged_in): ?>
                <h3><i class="fas fa-pen"></i> Gửi đánh giá của bạn</h3>
                <form method="POST" action="<?php echo base_url('index.php?page=product-detail&slug=' . rawurlencode($slug)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label for="review-rating">Điểm đánh giá</label>
                        <select class="form-control" id="review-rating" name="rating" required>
                            <option value="">Chọn số sao</option>
                            <option value="5">5 sao - Rất tốt</option>
                            <option value="4">4 sao - Tốt</option>
                            <option value="3">3 sao - Bình thường</option>
                            <option value="2">2 sao - Chưa tốt</option>
                            <option value="1">1 sao - Không hài lòng</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="review-comment">Nội dung đánh giá</label>
                        <textarea class="form-control" id="review-comment" name="comment" rows="4" required maxlength="2000"></textarea>
                    </div>
                    <button class="btn btn-primary" type="submit" name="submit_review" value="1">
                        <i class="fas fa-paper-plane"></i> Gửi đánh giá
                    </button>
                </form>
            <?php else: ?>
                <h3><i class="fas fa-pen"></i> Bạn đã mua sản phẩm này?</h3>
                <p><a href="<?php echo base_url('index.php?page=login'); ?>">Đăng nhập</a> để gửi đánh giá sản phẩm.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Tái sử dụng thẻ sản phẩm dùng chung để hiển thị sản phẩm cùng danh mục. -->
    <?php if (!empty($related)): ?>
        <section class="related-products">
            <h2 class="section-title">Sản phẩm liên quan</h2>
            <div class="products-grid">
                <?php foreach ($related as $product): ?>
                    <?php include BASE_PATH . '/layouts/public/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<!-- Dữ liệu biến thể được đưa sang JavaScript để cập nhật lựa chọn size/màu/tồn kho. -->
<script id="variants-data" type="application/json"><?php echo json_encode($all_variants, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
<script src="<?php echo asset('js/variant-selector.js'); ?>?v=<?php echo filemtime(BASE_PATH . '/assets/js/variant-selector.js'); ?>"></script>
<script>
document.querySelectorAll('.thumbnail-button').forEach(function (button) {
    button.addEventListener('click', function () {
        var mainImage = document.getElementById('mainProductImage');
        if (mainImage) mainImage.src = this.dataset.image;
        document.querySelectorAll('.thumbnail-button').forEach(function (thumbnail) {
            thumbnail.classList.remove('active');
            thumbnail.setAttribute('aria-pressed', 'false');
        });
        this.classList.add('active');
        this.setAttribute('aria-pressed', 'true');
    });
});
</script>
