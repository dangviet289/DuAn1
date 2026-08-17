<?php
/**
 * Bảng điều khiển bộ lọc sản phẩm (Filter Form Panel)
 */
$filters = $filters ?? [];
$category = (array) ($category ?? []);
$isCategoryPage = !empty($category);
$selectedSort = $_GET['sort'] ?? ($filters['sort'] ?? 'newest');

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

<form id="phone-filter-card-panel" method="get" action="<?= BASE_URL ?>" class="phone-filter-card-panel" style="display: none;">
    <!-- Preserve existing state -->
    <input type="hidden" name="act" value="<?= $isCategoryPage ? 'category' : 'products' ?>">
    <?php if ($isCategoryPage && !empty($category['slug'])) : ?>
        <input type="hidden" name="slug" value="<?= e($category['slug']) ?>">
    <?php endif; ?>
    <?php if (($_GET['featured'] ?? '') === '1') : ?>
        <input type="hidden" name="featured" value="1">
    <?php endif; ?>
    <?php if (!empty($_GET['search'])) : ?>
        <input type="hidden" name="search" value="<?= e($_GET['search']) ?>">
    <?php endif; ?>
    <input type="hidden" name="sort" value="<?= e($selectedSort) ?>">

    <!-- Selected values hidden inputs -->
    <input type="hidden" name="price_range" id="filter-input-price-range" value="<?= e($selectedPriceRange) ?>">
    <input type="hidden" name="ram" id="filter-input-ram" value="<?= e($selectedRam) ?>">
    <input type="hidden" name="storage" id="filter-input-storage" value="<?= e($selectedStorage) ?>">

    <div class="filter-card-header">
        <div class="filter-card-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
            </svg>
            <h3>Bộ lọc tìm kiếm nâng cao</h3>
        </div>
        <?php if ($activeFilterCount > 0) : ?>
            <a href="<?= BASE_URL ?>?act=<?= $isCategoryPage ? 'category&amp;slug=' . urlencode($category['slug'] ?? '') : 'products' ?>" class="btn-clear-filters">
                ✕ Xóa tất cả (<?= $activeFilterCount ?>)
            </a>
        <?php endif; ?>
    </div>

    <div class="filter-groups-grid">
        <!-- 1. Khoảng giá -->
        <div class="filter-group-item filter-group-wide">
            <label class="filter-group-label">Khoảng giá</label>
            <div class="filter-chips-container">
                <button type="button" class="filter-chip <?= $selectedPriceRange === 'under-5m' ? 'is-selected' : '' ?>" data-target="price_range" data-value="under-5m">
                    Dưới 5 triệu
                </button>
                <button type="button" class="filter-chip <?= $selectedPriceRange === '5m-10m' ? 'is-selected' : '' ?>" data-target="price_range" data-value="5m-10m">
                    5 - 10 triệu
                </button>
                <button type="button" class="filter-chip <?= $selectedPriceRange === '10m-15m' ? 'is-selected' : '' ?>" data-target="price_range" data-value="10m-15m">
                    10 - 15 triệu
                </button>
                <button type="button" class="filter-chip <?= $selectedPriceRange === '15m-25m' ? 'is-selected' : '' ?>" data-target="price_range" data-value="15m-25m">
                    15 - 25 triệu
                </button>
                <button type="button" class="filter-chip <?= $selectedPriceRange === 'over-25m' ? 'is-selected' : '' ?>" data-target="price_range" data-value="over-25m">
                    Trên 25 triệu
                </button>
            </div>
            
            <div class="custom-price-inputs">
                <span class="custom-price-label">Hoặc nhập khoảng giá (VNĐ):</span>
                <div class="price-input-pair">
                    <input type="number" name="price_min" placeholder="Từ (VD: 3000000)" value="<?= e($selectedPriceMin) ?>" step="100000" min="0">
                    <span>—</span>
                    <input type="number" name="price_max" placeholder="Đến (VD: 15000000)" value="<?= e($selectedPriceMax) ?>" step="100000" min="0">
                </div>
            </div>
        </div>

        <!-- 2. Dung lượng RAM -->
        <div class="filter-group-item">
            <label class="filter-group-label">Dung lượng RAM</label>
            <div class="filter-chips-container">
                <?php foreach (['4GB', '6GB', '8GB', '12GB', '16GB'] as $ramOpt) : ?>
                    <button type="button" class="filter-chip <?= $selectedRam === $ramOpt ? 'is-selected' : '' ?>" data-target="ram" data-value="<?= $ramOpt ?>">
                        <?= $ramOpt ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 3. Bộ nhớ trong (Storage) -->
        <div class="filter-group-item">
            <label class="filter-group-label">Bộ nhớ trong</label>
            <div class="filter-chips-container">
                <?php foreach (['64GB', '128GB', '256GB', '512GB', '1TB'] as $storageOpt) : ?>
                    <button type="button" class="filter-chip <?= $selectedStorage === $storageOpt ? 'is-selected' : '' ?>" data-target="storage" data-value="<?= $storageOpt ?>">
                        <?= $storageOpt ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 4. Trạng thái hàng -->
        <div class="filter-group-item">
            <label class="filter-group-label">Trạng thái sản phẩm</label>
            <label class="stock-checkbox-label">
                <input type="checkbox" name="in_stock" value="1" <?= $selectedInStock ? 'checked' : '' ?>>
                <span>Chỉ hiển thị sản phẩm còn hàng</span>
            </label>
        </div>
    </div>

    <div class="filter-card-footer">
        <button type="button" class="btn-filter-close" id="btn-phone-filter-close">
            Hủy / Đóng
        </button>
        <button type="submit" class="btn-filter-submit">
            Áp dụng bộ lọc
        </button>
    </div>
</form>

<script defer src="<?= BASE_URL ?>assets/js/phone-filter.js?v=<?= time() ?>"></script>
