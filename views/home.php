<?php
/**
 * Dữ liệu cần truyền từ controller sang view này:
 *
 * $banners           -> SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order
 * $categories        -> SELECT * FROM categories WHERE is_active = 1 AND parent_id IS NULL
 * $featuredProducts  -> SELECT * FROM products WHERE is_featured = 1 AND is_active = 1 LIMIT 8
 * $top5ProductLatest -> SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT 5
 *
 * Mỗi phần tử product cần các cột: name, slug, thumbnail, price, sale_price,
 * rating, review_count, sold, stock (đúng như bảng `products` trong project_1.sql)
 */

// Định dạng tiền VNĐ
if (!function_exists('formatVnd')) {
    function formatVnd($value)
    {
        return number_format((float) $value, 0, ',', '.') . 'đ';
    }
}

// % giảm giá nếu có sale_price
if (!function_exists('discountPercent')) {
    function discountPercent($price, $salePrice)
    {
        if (empty($salePrice) || $salePrice >= $price) {
            return 0;
        }
        return (int) round((($price - $salePrice) / $price) * 100);
    }
}

$cartCount = 0;
foreach (($_SESSION['cart'] ?? []) as $cartItem) {
    $cartCount += (int) ($cartItem['quantity'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - Cửa hàng Công nghệ Hiện đại</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/storefront-common.css?v=20260812b">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/home.css?v=20260812e">
</head>

<body>
    <?php include './views/components/header.php'; ?>

    <?php
    $homeCategories = array_slice($categories ?? [], 0, 2);
    ?>

    <section class="banner-section home-banner-section">
        <div class="wrap">
            <div class="hero-carousel-container">
                <?php if (!empty($banners)) : ?>
                    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php foreach ($banners as $i => $banner) : ?>
                                <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                                    <div class="hero-slide">
                                        <?php if (!empty($banner['image'])) : ?>
                                            <img src="<?= e(image_url($banner['image'])) ?>" alt="<?= e($banner['title'] ?? '') ?>">
                                        <?php endif; ?>
                                        <div class="hero-caption">
                                            <div class="eyebrow">Ưu đãi độc quyền</div>
                                            <h2><?= htmlspecialchars($banner['title'] ?? 'Khuyến mãi đặc biệt') ?></h2>
                                            <a href="<?= htmlspecialchars($banner['link'] ?? '#') ?>" class="btn-hero">
                                                Khám phá ngay
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($banners) > 1) : ?>
                            <div class="carousel-indicators">
                                <?php foreach ($banners as $i => $banner) : ?>
                                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>"></button>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </button>
                        <?php endif; ?>
                    </div>
                <?php else : ?>
                    <div class="hero-slide">
                        <div class="hero-caption">
                            <div class="eyebrow">Welcome to Store</div>
                            <h2>Công nghệ đỉnh cao, kiến tạo tương lai</h2>
                            <a href="<?= BASE_URL ?>?act=products" class="btn-hero">
                                Trải nghiệm ngay
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="hero">
        <div class="wrap">
            <div class="hero-top">
                <div>
                    <span class="eyebrow">Chào mừng trở lại</span>
                    <h1>Chọn danh mục bạn cần</h1>
                    <p class="hero-sub">Điện thoại và laptop chính hãng, giá tốt mỗi ngày — bảo hành toàn quốc.</p>
                </div>
            </div>
            <?php if (!empty($homeCategories)) : ?>
                <div class="category-grid">
                    <?php foreach ($homeCategories as $category) : ?>
                        <a class="cat-card" href="<?= BASE_URL ?>?act=category&amp;slug=<?= urlencode($category['slug']) ?>">
                            <div class="cat-icon">
<<<<<<< HEAD
                                <?= resolveCategoryHomeIcon((string) ($category['slug'] ?? ''), $category['image'] ?? null) ?>
=======
                                <?php if (!empty($category['image'])) : ?>
                                    <img class="category-icon-image" src="<?= e(image_url($category['image'])) ?>" alt="<?= e($category['name']) ?>">
                                <?php else : ?>
                                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2.2"/><line x1="11" y1="18.5" x2="13" y2="18.5"/></svg>
                                <?php endif; ?>
>>>>>>> 7cc691c (update staff)
                            </div>
                            <div class="cat-text">
                                <h3><?= htmlspecialchars($category['name']) ?></h3>
                                <p>Khám phá sản phẩm chất lượng cao</p>
                            </div>
                            <div class="cat-arrow">→</div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section>
        <div class="wrap">
            <div class="sec-head">
                <div>
                    <span class="eyebrow">Xu hướng hiện nay</span>
                    <h2>Sản phẩm nổi bật</h2>
                </div>
                <a class="view-all" href="<?= BASE_URL ?>?act=products">Xem tất cả →</a>
            </div>

            <?php if (!empty($featuredProducts)) : ?>
                <div class="product-grid">
                    <?php foreach ($featuredProducts as $product) :
                        $percent = discountPercent($product['price'], $product['sale_price'] ?? null);
                        $rating = (float) ($product['rating'] ?? 0);
                    ?>
                        <a class="p-card" href="<?= BASE_URL ?>?act=product-detail&amp;slug=<?= urlencode($product['slug']) ?>">
                            <div class="p-media">
                                <?php if ($percent > 0) : ?><span class="p-badge">-<?= $percent ?>%</span><?php endif; ?>
                                <?php if (!empty($product['thumbnail'])) : ?>
<<<<<<< HEAD
                                    <img src="<?= e(normalizeProductImageUrl($product['thumbnail'])) ?>" alt="<?= e($product['name']) ?>">
=======
                                    <img src="<?= e(image_url($product['thumbnail'])) ?>" alt="<?= e($product['name']) ?>">
>>>>>>> 7cc691c (update staff)
                                <?php else : ?>
                                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="7" y="2" width="10" height="20" rx="2"/></svg>
                                <?php endif; ?>
                            </div>
                            <div class="p-body">
                                <div class="p-name"><?= htmlspecialchars($product['name']) ?></div>
                                <div class="p-rating"><span class="stars">★★★★★</span> <?= number_format($rating, 1) ?> (<?= (int) ($product['review_count'] ?? 0) ?>)</div>
                                <div class="p-price">
                                    <?php if ($percent > 0) : ?>
                                        <span class="now"><?= formatVnd($product['sale_price']) ?></span>
                                        <span class="old"><?= formatVnd($product['price']) ?></span>
                                    <?php else : ?>
                                        <span class="now"><?= formatVnd($product['price']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="p-sold">Đã bán <?= (int) ($product['sold'] ?? 0) ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section>
        <div class="wrap">
            <div class="sec-head">
                <div>
                    <span class="eyebrow">Hàng mới cập bến</span>
                    <h2>Top 5 sản phẩm mới nhất</h2>
                </div>
                <a class="view-all" href="<?= BASE_URL ?>?act=products&amp;sort=newest">Xem tất cả →</a>
            </div>

            <?php if (!empty($top5ProductLatest)) : ?>
                <div class="top5">
                    <?php foreach ($top5ProductLatest as $index => $product) :
                        $percent = discountPercent($product['price'], $product['sale_price'] ?? null);
                        $displayPrice = $percent > 0 ? $product['sale_price'] : $product['price'];
                    ?>
                        <a class="top5-row" href="<?= BASE_URL ?>?act=product-detail&amp;slug=<?= urlencode($product['slug']) ?>">
                            <div class="rank r<?= min(5, $index + 1) ?>"><?= $index + 1 ?></div>
                            <div class="top5-thumb">
                                <?php if (!empty($product['thumbnail'])) : ?>
<<<<<<< HEAD
                                    <img src="<?= e(normalizeProductImageUrl($product['thumbnail'])) ?>" alt="<?= e($product['name']) ?>">
=======
                                    <img src="<?= e(image_url($product['thumbnail'])) ?>" alt="<?= e($product['name']) ?>">
>>>>>>> 7cc691c (update staff)
                                <?php else : ?>
                                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="7" y="2" width="10" height="20" rx="2"/></svg>
                                <?php endif; ?>
                            </div>
                            <div class="top5-info">
                                <div class="name"><?= htmlspecialchars($product['name']) ?></div>
                                <?php if (!empty($product['created_at'])) : ?>
                                    <div class="date">Đăng ngày <?= date('d/m/Y', strtotime($product['created_at'])) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="top5-price"><?= formatVnd($displayPrice) ?></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="home-section-tight">
        <div class="wrap">
            <div class="newsletter">
                <div>
                    <h3>Nhận voucher 10% cho đơn đầu tiên</h3>
                    <p>Đăng ký email để nhận ưu đãi và tin công nghệ mới nhất từ VietPhone.</p>
                </div>
                <div class="newsletter-form">
                    <input type="text" placeholder="Nhập email của bạn">
                    <button>Đăng ký ngay</button>
                </div>
            </div>
        </div>
    </section>
    <?php include './views/components/footer.php'; ?>
</body>

</html>
