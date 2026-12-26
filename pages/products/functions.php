<?php
require_once __DIR__ . '/../../helpers/database.php';
require_once __DIR__ . '/../../admin/pages/warehouse/functions.php';

/**
 * Lấy danh sách sản phẩm đang hoạt động, có thể lọc, sắp xếp và phân trang.
 *
 * Các khóa lọc hỗ trợ: category_id, category_slug, category_ids, price_min,
 * price_max, color_ids, size_ids, is_featured, is_new, is_sale, search và sort.
 * Sản phẩm được trả về kèm tên/slug danh mục, điểm đánh giá trung bình và số
 * đánh giá. sort nhận price_asc, price_desc, best_seller hoặc newest; mặc định
 * sắp xếp mới nhất trước. LIMIT/OFFSET xác định số sản phẩm và vị trí bắt đầu.
 *
 * @param int $limit Số sản phẩm tối đa cần lấy.
 * @param int $offset Số sản phẩm bỏ qua trước khi lấy kết quả.
 * @param array $c Các điều kiện lọc tùy chọn.
 * @return array Danh sách sản phẩm phù hợp.
 */
function products_get_all($limit = PRODUCTS_PER_PAGE, $offset = 0, $c = []) {
    $sql = "SELECT p.*,
                   c.name AS category_name,
                   c.slug AS category_slug,
                   COALESCE(AVG(r.rating), 0) AS avg_rating,
                   COUNT(r.id) AS review_count
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN reviews r ON p.id = r.product_id
            WHERE p.status = 1";
    $params = [];

    if (!empty($c['category_id'])) {
        $sql .= " AND p.category_id = ?";
        $params[] = $c['category_id'];
    }

    if (!empty($c['category_slug'])) {
        $sql .= " AND c.slug = ?";
        $params[] = $c['category_slug'];
    }

    if (!empty($c['category_ids'])) {
        $categoryIds = array_map('intval', $c['category_ids']);
        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
        $sql .= " AND p.category_id IN ($placeholders)";
        $params = array_merge($params, $categoryIds);
    }

    if (isset($c['price_min']) && $c['price_min'] !== '') {
        $sql .= " AND COALESCE(NULLIF(p.sale_price, 0), p.price) >= ?";
        $params[] = $c['price_min'];
    }

    if (isset($c['price_max']) && $c['price_max'] !== '') {
        $sql .= " AND COALESCE(NULLIF(p.sale_price, 0), p.price) <= ?";
        $params[] = $c['price_max'];
    }

    $variantFilters = [];

    if (!empty($c['color_ids'])) {
        $colorIds = array_map('intval', $c['color_ids']);
        $placeholders = implode(',', array_fill(0, count($colorIds), '?'));
        $variantFilters[] = "pv.color_id IN ($placeholders)";
        $params = array_merge($params, $colorIds);
    }

    if (!empty($c['size_ids'])) {
        $sizeIds = array_map('intval', $c['size_ids']);
        $placeholders = implode(',', array_fill(0, count($sizeIds), '?'));
        $variantFilters[] = "pv.size_id IN ($placeholders)";
        $params = array_merge($params, $sizeIds);
    }

    if ($variantFilters) {
        $sql .= " AND EXISTS (
            SELECT 1
            FROM product_variants pv
            WHERE pv.product_id = p.id
              AND pv.status = 1
              AND pv.stock > 0
              AND " . implode(' AND ', $variantFilters) . "
        )";
    }

    if (!empty($c['is_featured'])) {
        $sql .= " AND p.is_featured = 1";
    }

    if (!empty($c['is_new'])) {
        $sql .= " AND p.is_new = 1";
    }

    if (!empty($c['is_sale'])) {
        $sql .= " AND p.is_sale = 1";
    }

    if (!empty($c['search'])) {
        $sql .= " AND p.name LIKE ?";
        $params[] = '%' . $c['search'] . '%';
    }

    $sql .= " GROUP BY p.id";
    $orderBy = 'p.created_at DESC';

    if (!empty($c['sort'])) {
        $orderBy = match ($c['sort']) {
            'price_asc' => 'COALESCE(NULLIF(p.sale_price, 0), p.price) ASC',
            'price_desc' => 'COALESCE(NULLIF(p.sale_price, 0), p.price) DESC',
            'best_seller' => 'p.total_sold DESC',
            'newest' => 'p.created_at DESC',
            default => $orderBy
        };
    }

    $sql .= " ORDER BY $orderBy LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;

    return db_fetch_all($sql, $params);
}

/**
 * Đếm sản phẩm phù hợp với các điều kiện lọc, dùng để tính số trang.
 *
 * Các khóa lọc giống products_get_all(), ngoại trừ sort vì không ảnh hưởng
 * đến số lượng kết quả. Điều kiện được áp dụng để số đếm khớp với danh sách.
 *
 * @param array $c Các điều kiện lọc tùy chọn.
 * @return int|string Tổng số sản phẩm phù hợp do PDO trả về.
 */
function products_count($c = []) {
    $sql = "SELECT COUNT(*)
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.status = 1";
    $params = [];

    if (!empty($c['category_id'])) {
        $sql .= " AND p.category_id = ?";
        $params[] = $c['category_id'];
    }

    if (!empty($c['category_slug'])) {
        $sql .= " AND c.slug = ?";
        $params[] = $c['category_slug'];
    }

    if (!empty($c['category_ids'])) {
        $categoryIds = array_map('intval', $c['category_ids']);
        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
        $sql .= " AND p.category_id IN ($placeholders)";
        $params = array_merge($params, $categoryIds);
    }

    if (isset($c['price_min']) && $c['price_min'] !== '') {
        $sql .= " AND COALESCE(NULLIF(p.sale_price, 0), p.price) >= ?";
        $params[] = $c['price_min'];
    }

    if (isset($c['price_max']) && $c['price_max'] !== '') {
        $sql .= " AND COALESCE(NULLIF(p.sale_price, 0), p.price) <= ?";
        $params[] = $c['price_max'];
    }

    $variantFilters = [];

    if (!empty($c['color_ids'])) {
        $colorIds = array_map('intval', $c['color_ids']);
        $placeholders = implode(',', array_fill(0, count($colorIds), '?'));
        $variantFilters[] = "pv.color_id IN ($placeholders)";
        $params = array_merge($params, $colorIds);
    }

    if (!empty($c['size_ids'])) {
        $sizeIds = array_map('intval', $c['size_ids']);
        $placeholders = implode(',', array_fill(0, count($sizeIds), '?'));
        $variantFilters[] = "pv.size_id IN ($placeholders)";
        $params = array_merge($params, $sizeIds);
    }

    if ($variantFilters) {
        $sql .= " AND EXISTS (
            SELECT 1
            FROM product_variants pv
            WHERE pv.product_id = p.id
              AND pv.status = 1
              AND pv.stock > 0
              AND " . implode(' AND ', $variantFilters) . "
        )";
    }

    if (!empty($c['is_featured'])) {
        $sql .= " AND p.is_featured = 1";
    }

    if (!empty($c['is_new'])) {
        $sql .= " AND p.is_new = 1";
    }

    if (!empty($c['is_sale'])) {
        $sql .= " AND p.is_sale = 1";
    }

    if (!empty($c['search'])) {
        $sql .= " AND p.name LIKE ?";
        $params[] = '%' . $c['search'] . '%';
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

/**
 * Lấy các lựa chọn size và màu còn hàng trong những danh mục được chỉ định.
 *
 * ID danh mục được ép về số nguyên, bỏ giá trị rỗng và loại bỏ ID trùng.
 * Chỉ lấy sản phẩm, biến thể, size và màu đang hoạt động; biến thể phải còn kho.
 *
 * @param array $categoryIds Danh sách ID danh mục cần lấy lựa chọn bộ lọc.
 * @return array Mảng gồm sizes và colors; cả hai là mảng rỗng nếu không có ID.
 */
function products_get_category_filter_options($categoryIds) {
    $categoryIds = array_values(array_unique(array_filter(array_map('intval', $categoryIds))));
    if (empty($categoryIds)) return ['sizes' => [], 'colors' => []];

    $categoryPlaceholders = implode(',', array_fill(0, count($categoryIds), '?'));
    $sizeStmt = db()->prepare(
        "SELECT DISTINCT s.id, COALESCE(NULLIF(s.label, ''), s.name) AS name, s.sort_order
         FROM products p
         JOIN product_variants pv
            ON pv.product_id = p.id AND pv.status = 1 AND pv.stock > 0
         JOIN sizes s ON s.id = pv.size_id AND s.status = 1
         WHERE p.status = 1 AND p.category_id IN ($categoryPlaceholders)
         ORDER BY s.sort_order, name"
    );
    $sizeStmt->execute($categoryIds);

    $colorStmt = db()->prepare(
        "SELECT DISTINCT c.id, c.name, c.hex_code
         FROM products p
         JOIN product_variants pv
            ON pv.product_id = p.id AND pv.status = 1 AND pv.stock > 0
         JOIN colors c ON c.id = pv.color_id AND c.status = 1
         WHERE p.status = 1 AND p.category_id IN ($categoryPlaceholders)
         ORDER BY c.sort_order, c.name"
    );
    $colorStmt->execute($categoryIds);

    return ['sizes' => $sizeStmt->fetchAll(), 'colors' => $colorStmt->fetchAll()];
}

/**
 * Tìm một sản phẩm đang hoạt động theo slug và kèm thông tin danh mục.
 *
 * @param string $slug Slug sản phẩm trên URL.
 * @return array|false Dữ liệu sản phẩm nếu tìm thấy, ngược lại false.
 */
function product_get_by_slug($slug) {
    return db_fetch_one(
        "SELECT p.*, c.name AS category_name, c.slug AS category_slug
         FROM products p
         LEFT JOIN categories c ON p.category_id = c.id
         WHERE p.slug = ? AND p.status = 1",
        [$slug]
    );
}

/**
 * Tìm một sản phẩm đang hoạt động theo ID và kèm thông tin danh mục.
 *
 * @param int $id ID sản phẩm.
 * @return array|false Dữ liệu sản phẩm nếu tìm thấy, ngược lại false.
 */
function product_get_by_id($id) {
    return db_fetch_one(
        "SELECT p.*, c.name AS category_name, c.slug AS category_slug
         FROM products p
         LEFT JOIN categories c ON p.category_id = c.id
         WHERE p.id = ? AND p.status = 1",
        [$id]
    );
}

/**
 * Lấy ngẫu nhiên một số sản phẩm đang hoạt động cùng danh mục.
 *
 * @param int $cat_id ID danh mục của sản phẩm liên quan.
 * @param int $ex_id ID sản phẩm cần loại khỏi kết quả.
 * @param int $limit Số sản phẩm tối đa cần lấy, mặc định là 4.
 * @return array Danh sách sản phẩm liên quan.
 */
function products_get_related($cat_id, $ex_id, $limit = 4) {
    return db_fetch_all(
        "SELECT *
         FROM products
         WHERE category_id = ? AND id != ? AND status = 1
         ORDER BY RAND()
         LIMIT ?",
        [$cat_id, $ex_id, $limit]
    );
}

/**
 * Tăng bộ đếm lượt xem của sản phẩm lên một.
 *
 * @param int $id ID sản phẩm được xem.
 * @return void
 */
function product_increment_view($id) {
    db_execute(
        "UPDATE products
         SET view_count = view_count + 1
         WHERE id = ?",
        [$id]
    );
}

/**
 * Đồng bộ tổng tồn kho sản phẩm bằng tổng tồn kho các biến thể đang hoạt động.
 *
 * @param int $pid ID sản phẩm cần tính lại tồn kho.
 * @return void
 */
function product_update_total_stock($pid) {
    db_execute(
        "UPDATE products
         SET total_stock = (
             SELECT COALESCE(SUM(stock), 0)
             FROM product_variants
             WHERE product_id = ? AND status = 1
         )
         WHERE id = ?",
        [$pid, $pid]
    );
}

/**
 * Tạo sản phẩm mới từ dữ liệu đã được chuẩn bị bởi nơi gọi hàm.
 *
 * Mảng $d cần có name, slug, price, category_id và image. Các trường mô tả,
 * giá khuyến mãi, SKU, ảnh phụ và cờ featured/new/sale có giá trị mặc định.
 * Sản phẩm mới được tạo ở trạng thái hoạt động.
 *
 * @param array $d Dữ liệu sản phẩm cần lưu.
 * @return string ID sản phẩm vừa tạo do PDO trả về.
 */
function product_create($d) {
    $sql = "INSERT INTO products (
                name, slug, description, short_description, price, sale_price,
                category_id, sku, image, images, is_featured, is_new, is_sale, status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
    db_execute($sql, [
        $d['name'],
        $d['slug'],
        $d['description'] ?? '',
        $d['short_description'] ?? '',
        $d['price'],
        $d['sale_price'] ?? null,
        $d['category_id'],
        $d['sku'] ?? '',
        $d['image'],
        $d['images'] ?? null,
        $d['is_featured'] ?? 0,
        $d['is_new'] ?? 0,
        $d['is_sale'] ?? 0
    ]);
    return db()->lastInsertId();
}

/**
 * Cập nhật các thông tin cơ bản của một sản phẩm theo ID.
 *
 * Mảng $d chứa các trường thông tin tương tự product_create(); ID được truyền
 * riêng để xác định bản ghi cần cập nhật.
 *
 * @param int $id ID sản phẩm cần sửa.
 * @param array $d Dữ liệu mới của sản phẩm.
 * @return bool Kết quả thực thi câu lệnh UPDATE.
 */
function product_update($id, $d) {
    $sql = "UPDATE products
            SET name = ?, slug = ?, description = ?, short_description = ?,
                price = ?, sale_price = ?, category_id = ?, sku = ?,
                image = ?, images = ?, is_featured = ?, is_new = ?, is_sale = ?
            WHERE id = ?";
    return db_execute($sql, [
        $d['name'],
        $d['slug'],
        $d['description'] ?? '',
        $d['short_description'] ?? '',
        $d['price'],
        $d['sale_price'] ?? null,
        $d['category_id'],
        $d['sku'] ?? '',
        $d['image'],
        $d['images'] ?? null,
        $d['is_featured'] ?? 0,
        $d['is_new'] ?? 0,
        $d['is_sale'] ?? 0,
        $id
    ]);
}

/**
 * Ngừng hiển thị sản phẩm bằng cách chuyển trạng thái sang không hoạt động.
 *
 * Đây là xóa mềm: dữ liệu sản phẩm vẫn được giữ trong cơ sở dữ liệu.
 *
 * @param int $id ID sản phẩm cần ngừng hoạt động.
 * @return bool Kết quả thực thi câu lệnh UPDATE.
 */
function product_delete($id) {
    return db_execute(
        "UPDATE products
         SET status = 0
         WHERE id = ?",
        [$id]
    );
}

/**
 * Lấy các biến thể đang hoạt động của sản phẩm, kèm tên size và màu.
 *
 * Kết quả được sắp xếp theo thứ tự size rồi màu; không loại biến thể hết kho.
 *
 * @param int $productId ID sản phẩm.
 * @return array Danh sách biến thể.
 */
function variants_get_by_product($productId) {
    $sql = "SELECT pv.*,
                   s.name AS size_name,
                   s.label AS size_label,
                   c.name AS color_name,
                   c.hex_code
            FROM product_variants pv
            JOIN sizes s ON pv.size_id = s.id
            JOIN colors c ON pv.color_id = c.id
            WHERE pv.product_id = ? AND pv.status = 1
            ORDER BY s.sort_order, c.sort_order";
    $stmt = db()->prepare($sql);
    $stmt->execute([$productId]);
    return $stmt->fetchAll();
}

/**
 * Tìm biến thể theo ID, kèm thông tin size, màu và sản phẩm cơ sở.
 *
 * @param int $id ID biến thể.
 * @return array|false Dữ liệu biến thể nếu tìm thấy, ngược lại false.
 */
function variant_get_by_id($id) {
    $sql = "SELECT pv.*,
                   s.name AS size_name,
                   c.name AS color_name,
                   c.hex_code,
                   p.name AS product_name,
                   p.price AS base_price
            FROM product_variants pv
            JOIN sizes s ON pv.size_id = s.id
            JOIN colors c ON pv.color_id = c.id
            JOIN products p ON pv.product_id = p.id
            WHERE pv.id = ?";
    $stmt = db()->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Tìm biến thể theo tổ hợp sản phẩm, size và màu.
 *
 * Chỉ trả về biến thể đang hoạt động; kết quả kèm tên sản phẩm và giá cơ sở.
 *
 * @param int $productId ID sản phẩm.
 * @param int $sizeId ID size.
 * @param int $colorId ID màu.
 * @return array|false Dữ liệu biến thể nếu tìm thấy, ngược lại false.
 */
function variant_get_by_combination($productId, $sizeId, $colorId) {
    $sql = "SELECT pv.*,
                   s.name AS size_name,
                   c.name AS color_name,
                   p.price AS base_price,
                   p.name AS product_name
            FROM product_variants pv
            JOIN sizes s ON pv.size_id = s.id
            JOIN colors c ON pv.color_id = c.id
            JOIN products p ON pv.product_id = p.id
            WHERE pv.product_id = ? AND pv.size_id = ? AND pv.color_id = ? AND pv.status = 1";
    $stmt = db()->prepare($sql);
    $stmt->execute([$productId, $sizeId, $colorId]);
    return $stmt->fetch();
}

/**
 * Lấy các size có ít nhất một biến thể đang hoạt động và còn hàng.
 *
 * @param int $productId ID sản phẩm.
 * @return array Danh sách size khả dụng.
 */
function variants_get_available_sizes($productId) {
    return db_fetch_all(
        "SELECT DISTINCT s.*
         FROM sizes s
         JOIN product_variants pv ON s.id = pv.size_id
         WHERE pv.product_id = ? AND pv.status = 1 AND pv.stock > 0
         ORDER BY s.sort_order",
        [$productId]
    );
}

/**
 * Lấy các màu còn hàng cho một size cụ thể của sản phẩm.
 *
 * @param int $productId ID sản phẩm.
 * @param int $sizeId ID size đã chọn.
 * @return array Danh sách màu khả dụng.
 */
function variants_get_available_colors($productId, $sizeId) {
    return db_fetch_all(
        "SELECT DISTINCT c.*
         FROM colors c
         JOIN product_variants pv ON c.id = pv.color_id
         WHERE pv.product_id = ? AND pv.size_id = ? AND pv.status = 1 AND pv.stock > 0
         ORDER BY c.sort_order",
        [$productId, $sizeId]
    );
}

/**
 * Tạo biến thể mới cho sản phẩm và ghi nhận tồn kho ban đầu nếu có.
 *
 * Hàm từ chối nếu tổ hợp sản phẩm/size/màu đã tồn tại. Khi tạo thành công,
 * đồng bộ tổng tồn kho của sản phẩm; nếu stock lớn hơn 0 thì ghi lịch sử nhập kho.
 *
 * @param array $data Dữ liệu gồm product_id, size_id, color_id và tùy chọn sku,
 *        price_adjust, stock, image.
 * @return array Thành công gồm success và id; thất bại gồm success=false và message.
 */
function variant_create($data) {
    $existing = variant_get_by_combination($data['product_id'], $data['size_id'], $data['color_id']);
    if ($existing) return ['success' => false, 'message' => 'Biến thể đã tồn tại!'];

    db_execute(
        "INSERT INTO product_variants (
            product_id, size_id, color_id, sku, price_adjust, stock, image
         )
         VALUES (?, ?, ?, ?, ?, ?, ?)",
        [
            $data['product_id'],
            $data['size_id'],
            $data['color_id'],
            $data['sku'] ?? '',
            $data['price_adjust'] ?? 0,
            $data['stock'] ?? 0,
            $data['image'] ?? null
        ]
    );
    $variantId = db()->lastInsertId();

    product_update_total_stock($data['product_id']);
    if (($data['stock'] ?? 0) > 0) {
        stock_movement_log($variantId, $data['product_id'], 'in', $data['stock'], 'manual', null, 'Nhập kho khi tạo biến thể', $_SESSION['customer_id'] ?? null);
    }
    return ['success' => true, 'id' => $variantId];
}

/**
 * Cập nhật SKU, phần giá chênh lệch, tồn kho và ảnh của biến thể.
 *
 * Nếu tồn kho thay đổi, đồng bộ tổng tồn kho sản phẩm và ghi lịch sử điều chỉnh.
 *
 * @param int $id ID biến thể cần cập nhật.
 * @param array $data Dữ liệu mới; các trường không bắt buộc giữ giá trị mặc định
 *        theo logic hiện tại của hàm.
 * @return array success=true nếu cập nhật; nếu không tìm thấy thì trả message lỗi.
 */
function variant_update($id, $data) {
    $variant = variant_get_by_id($id);
    if (!$variant) return ['success' => false, 'message' => 'Không tìm thấy biến thể!'];

    $oldStock = $variant['stock'];
    $newStock = $data['stock'] ?? $oldStock;
    db_execute(
        "UPDATE product_variants
         SET sku = ?, price_adjust = ?, stock = ?, image = ?
         WHERE id = ?",
        [$data['sku'] ?? '', $data['price_adjust'] ?? 0, $newStock, $data['image'] ?? null, $id]
    );

    product_update_total_stock($variant['product_id']);
    $difference = $newStock - $oldStock;
    if ($difference != 0) {
        $type = $difference > 0 ? 'in' : 'adjust';
        stock_movement_log($id, $variant['product_id'], $type, $difference, 'manual', null, 'Điều chỉnh tồn kho', $_SESSION['customer_id'] ?? null);
    }
    return ['success' => true];
}

/**
 * Ngừng hoạt động một biến thể và cập nhật lại tổng tồn kho sản phẩm.
 *
 * Biến thể được xóa mềm bằng cách đặt status=0, không xóa dữ liệu khỏi database.
 *
 * @param int $id ID biến thể cần ngừng hoạt động.
 * @return array success=true nếu xử lý; nếu không tìm thấy thì trả message lỗi.
 */
function variant_delete($id) {
    $variant = variant_get_by_id($id);
    if (!$variant) return ['success' => false, 'message' => 'Không tìm thấy biến thể!'];
    db_execute(
        "UPDATE product_variants
         SET status = 0
         WHERE id = ?",
        [$id]
    );
    product_update_total_stock($variant['product_id']);
    return ['success' => true];
}

/**
 * Trừ tồn kho biến thể sau khi bán và cập nhật các số liệu liên quan.
 *
 * Nếu không tìm thấy biến thể hoặc tồn kho không đủ, hàm trả false. Nếu đủ,
 * hàm giảm stock, tăng số lượng đã bán của biến thể và sản phẩm, đồng bộ tổng
 * tồn kho sản phẩm, rồi ghi lịch sử xuất kho kiểu sale.
 *
 * @param int $variantId ID biến thể được bán.
 * @param int $quantity Số lượng cần trừ.
 * @return bool true nếu cập nhật tồn kho; false nếu không thể trừ.
 */
function variant_decrease_stock($variantId, $quantity) {
    $variant = variant_get_by_id($variantId);
    if (!$variant || $variant['stock'] < $quantity) return false;

    db_execute(
        "UPDATE product_variants
         SET stock = stock - ?, sold = sold + ?
         WHERE id = ?",
        [$quantity, $quantity, $variantId]
    );
    product_update_total_stock($variant['product_id']);

    db_execute(
        "UPDATE products
         SET total_sold = total_sold + ?
         WHERE id = ?",
        [$quantity, $variant['product_id']]
    );
    stock_movement_log($variantId, $variant['product_id'], 'sale', -$quantity, 'order', null, 'Bán hàng', $_SESSION['customer_id'] ?? null);
    return true;
}