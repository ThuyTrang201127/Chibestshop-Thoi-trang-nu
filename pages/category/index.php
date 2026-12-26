<?php require_once __DIR__ . '/../page-guard.php'; ?>

<div class="container page-container">
    <nav class="breadcrumb">
        <a href="<?php echo base_url(); ?>">Trang chủ</a> /
        <span><?php echo htmlspecialchars($category['name']); ?></span>
    </nav>
    
    <h1 class="page-title"><?php echo htmlspecialchars($category['name']); ?></h1>
    <?php if ($category['description']): ?>
        <p style="color: var(--text-light); margin-block-end: 20px;"><?php echo htmlspecialchars($category['description']); ?></p>
    <?php endif; ?>
    
    <div class="category-catalog">
        <aside class="category-filter">
            <h2><i class="fas fa-filter"></i> Bộ lọc</h2>
            <form method="GET" action="<?php echo base_url('index.php'); ?>">
                <input type="hidden" name="page" value="category">
                <input type="hidden" name="slug" value="<?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>">
                <?php if ($sort !== ''): ?>
                    <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort, ENT_QUOTES, 'UTF-8'); ?>">
                <?php endif; ?>

                <?php if (!empty($subcategories)): ?>
                    <fieldset class="filter-group">
                        <legend><i class="fas fa-shirt"></i> Kiểu dáng</legend>
                        <?php foreach ($subcategories as $subcategory): ?>
                            <label class="filter-option">
                                <input type="checkbox" name="subcategory[]" value="<?php echo (int)$subcategory['id']; ?>"
                                    <?php echo in_array((int)$subcategory['id'], $selectedSubcategoryIds, true) ? 'checked' : ''; ?>>
                                <span><?php echo htmlspecialchars($subcategory['name']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                <?php endif; ?>

                <fieldset class="filter-group">
                    <legend><i class="fas fa-sack-dollar"></i> Giá</legend>
                    <div class="price-filter-inputs">
                        <label>
                            <span class="sr-only">Giá từ</span>
                            <input type="number" name="price_min" min="0" step="1000" placeholder="Từ" value="<?php echo htmlspecialchars((string)$priceMin, ENT_QUOTES, 'UTF-8'); ?>">
                        </label>
                        <span>-</span>
                        <label>
                            <span class="sr-only">Giá đến</span>
                            <input type="number" name="price_max" min="0" step="1000" placeholder="Đến" value="<?php echo htmlspecialchars((string)$priceMax, ENT_QUOTES, 'UTF-8'); ?>">
                        </label>
                    </div>
                </fieldset>

                <?php if ($showSizeFilter && !empty($filterOptions['sizes'])): ?>
                    <fieldset class="filter-group">
                        <legend><i class="fas fa-ruler"></i> Kích cỡ</legend>
                        <?php foreach ($filterOptions['sizes'] as $size): ?>
                            <label class="filter-option">
                                <input type="checkbox" name="size[]" value="<?php echo (int)$size['id']; ?>"
                                    <?php echo in_array((int)$size['id'], $selectedSizeIds, true) ? 'checked' : ''; ?>>
                                <span><?php echo htmlspecialchars($size['name']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                <?php endif; ?>

                <?php if (!empty($filterOptions['colors'])): ?>
                    <fieldset class="filter-group">
                        <legend><i class="fas fa-palette"></i> Màu sắc</legend>
                        <?php foreach ($filterOptions['colors'] as $color): ?>
                            <label class="filter-option">
                                <input type="checkbox" name="color[]" value="<?php echo (int)$color['id']; ?>"
                                    <?php echo in_array((int)$color['id'], $selectedColorIds, true) ? 'checked' : ''; ?>>
                                <?php $colorHex = preg_match('/^#[0-9a-fA-F]{6}$/', $color['hex_code']) ? $color['hex_code'] : '#cccccc'; ?>
                                <span class="color-swatch" style="--filter-color: <?php echo htmlspecialchars($colorHex, ENT_QUOTES, 'UTF-8'); ?>"></span>
                                <span><?php echo htmlspecialchars($color['name']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                <?php endif; ?>

                <button class="btn btn-primary btn-block" type="submit">Áp dụng bộ lọc</button>
                <a class="filter-reset" href="<?php echo htmlspecialchars(route_url('category', ['slug' => $slug]), ENT_QUOTES, 'UTF-8'); ?>">Xóa bộ lọc</a>
            </form>
        </aside>

        <section class="category-products" aria-label="Danh sách sản phẩm">
            <div class="category-products-toolbar">
                <span style="color: var(--text-light);">Tìm thấy <?php echo $total; ?> sản phẩm</span>
                <form method="GET" action="<?php echo base_url('index.php'); ?>" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <input type="hidden" name="page" value="category">
                    <input type="hidden" name="slug" value="<?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php foreach ($selectedSubcategoryIds as $subcategoryId): ?>
                        <input type="hidden" name="subcategory[]" value="<?php echo $subcategoryId; ?>">
                    <?php endforeach; ?>
                    <?php foreach ($selectedSizeIds as $sizeId): ?>
                        <input type="hidden" name="size[]" value="<?php echo $sizeId; ?>">
                    <?php endforeach; ?>
                    <?php foreach ($selectedColorIds as $colorId): ?>
                        <input type="hidden" name="color[]" value="<?php echo $colorId; ?>">
                    <?php endforeach; ?>
                    <?php if ($priceMin !== ''): ?><input type="hidden" name="price_min" value="<?php echo htmlspecialchars((string)$priceMin, ENT_QUOTES, 'UTF-8'); ?>"><?php endif; ?>
                    <?php if ($priceMax !== ''): ?><input type="hidden" name="price_max" value="<?php echo htmlspecialchars((string)$priceMax, ENT_QUOTES, 'UTF-8'); ?>"><?php endif; ?>
                    <label for="category-sort">Sắp xếp:</label>
                    <select id="category-sort" name="sort" onchange="this.form.submit()" style="padding: 6px 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
                        <option value="">Mặc định</option>
                        <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Mới nhất</option>
                        <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Giá tăng dần</option>
                        <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Giá giảm dần</option>
                        <option value="best_seller" <?php echo $sort === 'best_seller' ? 'selected' : ''; ?>>Bán chạy</option>
                    </select>
                </form>
            </div>

            <?php if (empty($products)): ?>
                <div class="empty-cart">
                    <i class="fas fa-box-open"></i>
                    <h2>Chưa có sản phẩm</h2>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <?php include BASE_PATH . '/layouts/public/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <?php echo pagination($page, $total_pages, route_url('category', $paginationParams), 'p'); ?>
            <?php endif; ?>
        </section>
    </div>
</div>
