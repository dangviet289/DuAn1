<?php
/**
 * Nút kích hoạt bộ lọc sản phẩm (Phone Filter Trigger Button)
 */
$filters = $filters ?? [];
$selectedPriceRange = $filters['price_range'] ?? '';
$selectedPriceMin = $filters['price_min'] ?? '';
$selectedPriceMax = $filters['price_max'] ?? '';
$selectedRam = $filters['ram'] ?? '';
$selectedStorage = $filters['storage'] ?? '';
$selectedInStock = !empty($filters['in_stock']);

$activeFilterCount = 0;
if (!empty($selectedPriceRange) || !empty($selectedPriceMin) || !empty($selectedPriceMax)) $activeFilterCount++;
if (!empty($selectedRam)) $activeFilterCount++;
if (!empty($selectedStorage)) $activeFilterCount++;
if (!empty($selectedInStock)) $activeFilterCount++;
?>

<div class="phone-filter-wrapper">
    <button type="button" class="btn-filter-trigger <?= $activeFilterCount > 0 ? 'has-active' : '' ?>" id="phone-filter-toggle-btn" aria-expanded="false">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
        </svg>
        <span>Bộ lọc</span>
        <?php if ($activeFilterCount > 0) : ?>
            <span class="filter-count-badge"><?= $activeFilterCount ?></span>
        <?php endif; ?>
        <span class="filter-caret" id="phone-filter-caret">▼</span>
    </button>
</div>
