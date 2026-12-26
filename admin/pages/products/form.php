<?php require_once dirname(__DIR__, 2) . '/page-guard.php'; ?>

<h1 class="page-title"><i class="fas fa-<?php echo $id > 0 ? 'edit' : 'plus'; ?>"></i> <?php echo $id > 0 ? 'Sửa' : 'Thêm'; ?> sản phẩm</h1>

<div class="admin-card">
    <form method="POST" action="" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="save">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
            <div>
                <div class="form-group">
                    <label>Tên sản phẩm *</label>
                    <input type="text" name="name" required value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;">
                </div>
                <div class="form-group">
                    <label>Mô tả ngắn</label>
                    <textarea name="short_description" rows="2" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;"><?php echo htmlspecialchars($product['short_description'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Mô tả chi tiết</label>
                    <textarea name="description" rows="6" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                </div>
            </div>
            <div>
                <div class="form-group">
                    <label>Ảnh sản phẩm</label>
                    <?php if (!empty($product['image'])): ?>
                        <img src="<?php echo e(product_image($product['image'])); ?>" style="inline-size: 100%; border-radius: var(--radius); margin-block-end: 10px;" onerror="this.src='<?php echo asset('images/placeholder.svg'); ?>'">
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*" style="inline-size: 100%; padding: 8px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;">
                </div>
                <div class="form-group">
                    <label>Giá gốc *</label>
                    <input type="number" name="price" required min="0" step="1000" value="<?php echo $product['price'] ?? ''; ?>" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;">
                </div>
                <div class="form-group">
                    <label>Giá sale (để trống nếu không sale)</label>
                    <input type="number" name="sale_price" min="0" step="1000" value="<?php echo $product['sale_price'] ?? ''; ?>" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;">
                </div>
                <div class="form-group">
                    <label>Danh mục *</label>
                    <select name="category_id" required style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;">
                        <option value="">-- Chọn danh mục --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($product['category_id'] ?? '') == $cat['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>SKU</label>
                    <input type="text" name="sku" value="<?php echo htmlspecialchars($product['sku'] ?? ''); ?>" style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius); box-sizing: border-box;">
                </div>
            </div>
        </div>
        
        <div class="form-group" style="margin-block-start: 20px; display: flex; gap: 20px;">
            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="is_featured" value="1" <?php echo !empty($product['is_featured']) ? 'checked' : ''; ?>>
                <i class="fas fa-star" style="color: var(--warning);"></i> Nổi bật
            </label>
            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="is_new" value="1" <?php echo !empty($product['is_new']) ? 'checked' : ''; ?>>
                <i class="fas fa-sparkles" style="color: var(--success);"></i> Hàng mới
            </label>
            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="is_sale" value="1" <?php echo !empty($product['is_sale']) ? 'checked' : ''; ?>>
                <i class="fas fa-tag" style="color: var(--danger);"></i> Sale
            </label>
        </div>
        
        <div style="margin-block-start: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?php echo $id > 0 ? 'Cập nhật' : 'Thêm mới'; ?></button>
            <a href="<?php echo base_url('admin/?page=products'); ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
