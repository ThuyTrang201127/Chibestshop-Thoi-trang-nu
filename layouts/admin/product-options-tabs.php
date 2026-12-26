<?php
$option_sections = [
    'categories' => ['Danh mục', 'fa-tags'],
    'sizes' => ['Kích cỡ', 'fa-ruler'],
    'colors' => ['Màu sắc', 'fa-palette'],
];
$selected_option = $_GET['page'] === 'product-options'
    ? ($_GET['section'] ?? 'categories')
    : $_GET['page'];
?>
<div class="admin-tabs">
    <?php foreach ($option_sections as $section => [$label, $icon]): ?>
        <a class="tab-btn <?php echo $selected_option === $section ? 'active' : ''; ?>"
           href="<?php echo base_url('admin/?page=product-options&section=' . $section); ?>">
            <i class="fas <?php echo $icon; ?>"></i> <?php echo $label; ?>
        </a>
    <?php endforeach; ?>
</div>
