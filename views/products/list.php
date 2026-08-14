<?php
$pageTitle = $pageTitle ?? 'Sản phẩm';
// Ensure category is an array when used as array-access in templates
$category = (array) ($category ?? []);
$categories = $categories ?? [];
$products = $products ?? [];
$isCategoryPage = !empty($category);
$selectedSort = $_GET['sort'] ?? 'newest';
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
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/products-list.css?v=20260812b">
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
            <a class="category-tab <?= !$isCategoryPage ? 'is-active' : '' ?>" href="<?= BASE_URL ?>?act=products">Tất cả</a>
            <?php foreach ($categories as $item) : ?>
                <a class="category-tab <?= $isCategoryPage && $category['id'] == $item['id'] ? 'is-active' : '' ?>" href="<?= BASE_URL ?>?act=category&amp;slug=<?= urlencode($item['slug']) ?>">
                    <?php if (!empty($item['image'])) : ?>
                        <img src="<?= e($item['image']) ?>" alt="">
                    <?php endif; ?>
                    <?= e($item['name']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="catalog-toolbar">
            <div>
                <h2>Danh sách sản phẩm</h2>
                <p>Tìm thấy <?= count($products) ?> sản phẩm</p>
            </div>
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
                <select name="sort" aria-label="Sắp xếp sản phẩm" onchange="this.form.submit()">
                    <option value="newest" <?= $selectedSort === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                    <option value="price-asc" <?= $selectedSort === 'price-asc' ? 'selected' : '' ?>>Giá thấp đến cao</option>
                    <option value="price-desc" <?= $selectedSort === 'price-desc' ? 'selected' : '' ?>>Giá cao đến thấp</option>
                </select>
            </form>
        </div>

        <section class="product-grid">
            <?php if (empty($products)) : ?>
                <div class="empty-state">
                    <div class="empty-state__icon">📦</div>
                    <h3>Danh mục chưa có sản phẩm</h3>
                    <p>Bạn có thể thêm sản phẩm trong trang quản trị hoặc chọn một danh mục khác.</p>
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
<<<<<<< HEAD
                            <img src="<?= e(normalizeProductImageUrl($item['thumbnail'] ?? '')) ?>" alt="<?= e($item['name']) ?>">
=======
                            <img src="<?= e(image_url($item['thumbnail'] ?? '')) ?>" alt="<?= e($item['name']) ?>">
>>>>>>> 7cc691c (update staff)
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
