<?php
$pageTitle = $pageTitle ?? 'Sản phẩm';
// Ensure category is an array when used as array-access in templates
$category = (array) ($category ?? []);
$categories = $categories ?? [];
$products = $products ?? [];
$filters = $filters ?? [];
$isCategoryPage = !empty($category);
$selectedSort = $filters['sort'] ?? ($_GET['sort'] ?? 'newest');

// Helper to generate URL removing specific filter parameters
function getFilterRemoveUrl($keysToRemove) {
    $params = $_GET;
    if (is_array($keysToRemove)) {
        foreach ($keysToRemove as $k) {
            unset($params[$k]);
        }
    } else {
        unset($params[$keysToRemove]);
    }
    return BASE_URL . '?' . http_build_query($params);
}

// Active filter badges list
$activeFilterBadges = [];
$priceRangeLabels = [
    'under-5m' => 'Dưới 5 triệu',
    '5m-10m'   => '5 - 10 triệu',
    '10m-15m'  => '10 - 15 triệu',
    '15m-25m'  => '15 - 25 triệu',
    'over-25m' => 'Trên 25 triệu',
];

if (!empty($filters['price_range']) && isset($priceRangeLabels[$filters['price_range']])) {
    $activeFilterBadges[] = [
        'label' => 'Giá: ' . $priceRangeLabels[$filters['price_range']],
        'remove_url' => getFilterRemoveUrl('price_range')
    ];
}
if (!empty($filters['price_min']) || !empty($filters['price_max'])) {
    $minTxt = !empty($filters['price_min']) ? formatVnd($filters['price_min']) : '0đ';
    $maxTxt = !empty($filters['price_max']) ? formatVnd($filters['price_max']) : 'Tối đa';
    $activeFilterBadges[] = [
        'label' => "Giá: $minTxt - $maxTxt",
        'remove_url' => getFilterRemoveUrl(['price_min', 'price_max'])
    ];
}
if (!empty($filters['ram'])) {
    $activeFilterBadges[] = [
        'label' => 'RAM: ' . $filters['ram'],
        'remove_url' => getFilterRemoveUrl('ram')
    ];
}
if (!empty($filters['storage'])) {
    $activeFilterBadges[] = [
        'label' => 'Bộ nhớ: ' . $filters['storage'],
        'remove_url' => getFilterRemoveUrl('storage')
    ];
}
if (!empty($filters['in_stock'])) {
    $activeFilterBadges[] = [
        'label' => 'Trạng thái: Còn hàng',
        'remove_url' => getFilterRemoveUrl('in_stock')
    ];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - Tech Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/storefront-common.css?v=20260812b">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/products-list.css?v=<?= time() ?>">
</head>
<body>
    <?php include './views/components/header.php'; ?>

    <main class="catalog-shell">
        <nav class="breadcrumb" aria-label="Đường dẫn">
            <a href="<?= BASE_URL ?>">Trang chủ</a>
            <span>/</span>
            <span><?= e($pageTitle) ?></span>
        </nav>

        <section class="catalog-hero">
            <div class="catalog-hero__eyebrow"><?= $isCategoryPage ? 'Danh mục sản phẩm' : 'Cửa hàng công nghệ' ?></div>
            <h1><?= e($pageTitle) ?></h1>
            <p>
                <?php if ($isCategoryPage) : ?>
                    Khám phá các sản phẩm <?= e(mb_strtolower($category['name'], 'UTF-8')) ?> mới nhất, xem giá bán và mở từng sản phẩm để xem đầy đủ thông số.
                <?php else : ?>
                    Khám phá điện thoại, laptop và các sản phẩm công nghệ đang có tại cửa hàng.
                <?php endif; ?>
            </p>
        </section>

        <nav class="category-tabs" aria-label="Danh mục sản phẩm">
            <a class="category-tab <?= !$isCategoryPage ? 'is-active' : '' ?>" href="<?= BASE_URL ?>?act=products">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                </svg>
                <span>Tất cả</span>
            </a>
            <?php foreach ($categories as $item) : ?>
                <a class="category-tab <?= $isCategoryPage && $category['id'] == $item['id'] ? 'is-active' : '' ?>" href="<?= BASE_URL ?>?act=category&amp;slug=<?= urlencode($item['slug']) ?>">
                    <?= resolveCategoryHomeIcon((string) ($item['slug'] ?? ''), $item['image'] ?? null) ?>
                    <span><?= e($item['name']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="catalog-toolbar">
            <div>
                <h2>Danh sách sản phẩm</h2>
                <p>Tìm thấy <strong><?= count($products) ?></strong> sản phẩm phù hợp</p>
            </div>
            <div class="catalog-toolbar__actions" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <?php include './views/components/phone_filter.php'; ?>

                <form class="sort-form" method="get" action="<?= BASE_URL ?>">
                    <input type="hidden" name="act" value="<?= $isCategoryPage ? 'category' : 'products' ?>">
                    <?php if ($isCategoryPage) : ?>
                        <input type="hidden" name="slug" value="<?= e($category['slug']) ?>">
                    <?php endif; ?>
                    <?php if (($_GET['featured'] ?? '') === '1') : ?>
                        <input type="hidden" name="featured" value="1">
                    <?php endif; ?>
                    <?php if (!empty($_GET['search'])) : ?>
                        <input type="hidden" name="search" value="<?= e($_GET['search']) ?>">
                    <?php endif; ?>

                    <!-- Preserve filters when sorting -->
                    <?php if (!empty($filters['price_range'])) : ?><input type="hidden" name="price_range" value="<?= e($filters['price_range']) ?>"><?php endif; ?>
                    <?php if (!empty($filters['price_min'])) : ?><input type="hidden" name="price_min" value="<?= e($filters['price_min']) ?>"><?php endif; ?>
                    <?php if (!empty($filters['price_max'])) : ?><input type="hidden" name="price_max" value="<?= e($filters['price_max']) ?>"><?php endif; ?>
                    <?php if (!empty($filters['ram'])) : ?><input type="hidden" name="ram" value="<?= e($filters['ram']) ?>"><?php endif; ?>
                    <?php if (!empty($filters['storage'])) : ?><input type="hidden" name="storage" value="<?= e($filters['storage']) ?>"><?php endif; ?>
                    <?php if (!empty($filters['in_stock'])) : ?><input type="hidden" name="in_stock" value="1"><?php endif; ?>

                    <select name="sort" aria-label="Sắp xếp sản phẩm" onchange="this.form.submit()">
                        <option value="newest" <?= $selectedSort === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                        <option value="price-asc" <?= $selectedSort === 'price-asc' ? 'selected' : '' ?>>Giá thấp đến cao</option>
                        <option value="price-desc" <?= $selectedSort === 'price-desc' ? 'selected' : '' ?>>Giá cao đến thấp</option>
                    </select>
                </form>
            </div>
        </div>

        <div id="phone-filter-panel-target">
            <?php include './views/components/phone_filter_panel.php'; ?>
        </div>

        <?php if (!empty($activeFilterBadges)) : ?>
            <div class="active-filter-bar">
                <span class="active-filter-title">Đang lọc theo:</span>
                <div class="active-filter-list">
                    <?php foreach ($activeFilterBadges as $badge) : ?>
                        <a href="<?= $badge['remove_url'] ?>" class="active-filter-badge">
                            <?= e($badge['label']) ?>
                            <span class="badge-remove-icon">×</span>
                        </a>
                    <?php endforeach; ?>
                    <a href="<?= BASE_URL ?>?act=<?= $isCategoryPage ? 'category&amp;slug=' . urlencode($category['slug'] ?? '') : 'products' ?>" class="active-filter-clear-all">
                        Xóa tất cả bộ lọc
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <section class="product-grid">
            <?php if (empty($products)) : ?>
                <div class="empty-state">
                    <div class="empty-state__icon">🔍</div>
                    <h3>Không tìm thấy sản phẩm phù hợp</h3>
                    <p>Rất tiếc, không có sản phẩm nào khớp với các bộ lọc bạn đã chọn. Vui lòng thử bỏ bớt bộ lọc hoặc chọn danh mục khác.</p>
                    <?php if (!empty($activeFilterBadges)) : ?>
                        <div style="margin-top: 16px;">
                            <a href="<?= BASE_URL ?>?act=<?= $isCategoryPage ? 'category&amp;slug=' . urlencode($category['slug'] ?? '') : 'products' ?>" class="btn btn-outline-secondary btn-sm" style="border-radius: 10px; font-weight: 600;">
                                Xóa tất cả bộ lọc
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else : ?>
                <?php foreach ($products as $item) :
                    $discount = discountPercent($item['price'], $item['sale_price'] ?? null);
                    $currentPrice = $discount > 0 ? $item['sale_price'] : $item['price'];
                    $rating = (float) ($item['rating'] ?? 0);
                ?>
                    <a class="catalog-card" href="<?= BASE_URL ?>?act=product-detail&amp;slug=<?= urlencode($item['slug']) ?>">
                        <div class="catalog-card__image">
                            <?php if ($discount > 0) : ?><span class="discount">-<?= $discount ?>%</span><?php endif; ?>
                            <img src="<?= e(normalizeProductImageUrl($item['thumbnail'] ?? '')) ?>" alt="<?= e($item['name']) ?>">
                        </div>
                        <div class="catalog-card__body">
                            <div class="catalog-card__meta"><?= e($item['category_name'] ?? 'Sản phẩm') ?></div>
                            <h3 class="catalog-card__name"><?= e($item['name']) ?></h3>
                            <div class="rating">
                                <span class="rating__stars">★</span>
                                <span><?= number_format($rating, 1) ?> · <?= (int) ($item['review_count'] ?? 0) ?> đánh giá</span>
                            </div>
                            <div class="price">
                                <span class="price__current"><?= formatVnd($currentPrice) ?></span>
                                <?php if ($discount > 0) : ?><span class="price__old"><?= formatVnd($item['price']) ?></span><?php endif; ?>
                            </div>
                            <div class="stock <?= (int) $item['stock'] <= 0 ? 'is-empty' : '' ?>">
                                <?= (int) $item['stock'] > 0 ? 'Còn ' . (int) $item['stock'] . ' sản phẩm' : 'Tạm hết hàng' ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>

    <?php include './views/components/footer.php'; ?>
</body>
</html>
