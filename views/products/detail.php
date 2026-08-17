<?php
$variants = normalizeProductVariants(array_values($variants ?? []));
$galleryImages = buildProductDetailGallery($product, $images ?? [], $variants);
$initialVariant = pickInitialProductVariant($variants);
$displayPrice = $initialVariant ? (float) $initialVariant['price'] : (float) ($product['sale_price'] ?: $product['price']);
$displayStock = $initialVariant ? (int) $initialVariant['stock'] : (int) ($product['stock'] ?? 0);
$initialGalleryImage = $initialVariant
    ? resolveVariantDisplayImage($initialVariant, $product, $galleryImages)
    : ($galleryImages[0] ?? normalizeProductImageUrl($product['thumbnail'] ?? ''));

if ($initialGalleryImage !== '' && !in_array($initialGalleryImage, $galleryImages, true)) {
    array_unshift($galleryImages, $initialGalleryImage);
}

$variantOptions = extractProductVariantOptions($variants);
$colors = $variantOptions['colors'];
$storages = $variantOptions['storages'];
$colorOptions = buildProductColorOptions($product, $variants, $initialVariant);
$variantsForJs = enrichVariantsForDetailJs($variants, $product, $galleryImages);

$specLabels = [
    'screen' => 'Màn hình', 'display' => 'Màn hình', 'chip' => 'Bộ vi xử lý',
    'cpu' => 'CPU', 'battery' => 'Pin', 'charging' => 'Sạc', 'camera' => 'Camera',
    'rear_camera' => 'Camera sau', 'front_camera' => 'Camera trước', 'ram' => 'RAM',
    'storage' => 'Bộ nhớ', 'graphics' => 'Card đồ họa', 'gpu' => 'GPU',
    'weight' => 'Khối lượng', 'os' => 'Hệ điều hành', 'ports' => 'Cổng kết nối',
    'connectivity' => 'Kết nối', 'dimensions' => 'Kích thước', 'material' => 'Chất liệu',
];
$categorySlug = $product['category_slug'] ?? '';
$specificationTitle = $categorySlug === 'dien-thoai' ? 'Thông số Điện thoại' : ($categorySlug === 'laptop' ? 'Thông số Laptop' : 'Thông số kỹ thuật');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($product['name']) ?> - VietPhone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/storefront-common.css?v=20260812b">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/products-detail.css?v=20260812d">
</head>
<body>
<?php include './views/components/header.php'; ?>
<main class="detail-shell">
    <nav class="breadcrumb-custom">
        <a href="<?= BASE_URL ?>">Trang chủ</a><span>/</span>
        <a href="<?= BASE_URL ?>?act=category&amp;slug=<?= urlencode($product['category_slug']) ?>"><?= e($product['category_name']) ?></a><span>/</span>
        <span><?= e($product['name']) ?></span>
    </nav>

    <section class="product-main">
        <div class="panel gallery">
            <div class="gallery-main"><img id="mainProductImage" src="<?= e($initialGalleryImage) ?>" alt="<?= e($product['name']) ?>"></div>
            <?php if (count($galleryImages) > 1) : ?>
                <div class="gallery-thumbs">
                    <?php foreach ($galleryImages as $index => $url) : ?>
                        <button class="gallery-thumb <?= $url === $initialGalleryImage ? 'is-active' : '' ?>" type="button" data-image="<?= e($url) ?>"><img src="<?= e($url) ?>" alt=""></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="panel product-info">
            <div class="meta">
                <span class="pill"><?= e($product['category_name']) ?></span>
                <?php if (!empty($product['brand_name'])) : ?><span class="pill"><?= e($product['brand_name']) ?></span><?php endif; ?>
                <span class="pill">Mã SP #<?= (int) $product['id'] ?></span>
            </div>
            <h1><?= e($product['name']) ?></h1>
            <div class="rating"><span class="stars">★★★★★</span><strong><?= number_format((float) ($product['rating'] ?? 0), 1) ?></strong><span><?= (int) ($product['review_count'] ?? 0) ?> đánh giá · Đã bán <?= (int) ($product['sold'] ?? 0) ?></span></div>

            <div class="price-row">
                <div class="price-current" id="displayPrice"><?= formatVnd($displayPrice) ?></div>
                <div class="variant-sku" id="variantSku"><?= $initialVariant ? 'SKU: ' . e($initialVariant['sku']) : 'Giá sản phẩm' ?></div>
            </div>

            <?php if (!empty($product['description'])) : ?><p class="description-short"><?= e($product['description']) ?></p><?php endif; ?>

            <?php if ($variants) : ?>
                <?php if ($storages) : ?>
                <div class="variant-block">
                    <div class="section-label">Phiên bản</div>
                    <div class="storage-grid" id="storageOptions">
                        <?php foreach ($storages as $storage) : ?>
                            <button class="storage-option" type="button" data-storage="<?= e($storage) ?>">
                                <span class="variant-check" aria-hidden="true">✓</span>
                                <?= e($storage) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($colors) : ?>
                <div class="variant-block">
                    <div class="section-label">Màu sắc</div>
                    <div class="color-list" id="colorOptions">
                        <?php foreach ($colorOptions as $option) :
                            $initialColorVariant = null;
                            foreach ($option['variants'] as $colorVariant) {
                                if (($colorVariant['storage'] ?? '') === ($initialVariant['storage'] ?? '')) {
                                    $initialColorVariant = $colorVariant;
                                    break;
                                }
                            }
                            $initialColorVariant = $initialColorVariant ?? ($option['variants'][0] ?? null);
                            ?>
                            <button class="color-option" type="button"
                                data-color="<?= e($option['color']) ?>"
                                data-image="<?= e($option['image']) ?>">
                                <span class="variant-check" aria-hidden="true">✓</span>
                                <span class="color-option__thumb">
                                    <img src="<?= e($option['image']) ?>" alt="<?= e($option['color']) ?>">
                                </span>
                                <span class="color-option__info">
                                    <strong class="color-option__name"><?= e($option['color']) ?></strong>
                                    <span class="color-option__price"><?= $initialColorVariant ? formatVnd((float) $initialColorVariant['price']) : '—' ?></span>
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="availability <?= $displayStock <= 0 ? 'is-empty' : '' ?>" id="availability">
                <span><?= $displayStock > 0 ? '✓' : '!' ?></span>
                <span><?= $displayStock > 0 ? 'Phiên bản này còn ' . $displayStock . ' sản phẩm' : 'Phiên bản này đang tạm hết hàng' ?></span>
            </div>

            <form method="post" action="<?= BASE_URL ?>?act=add-to-cart" id="cartForm">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <input type="hidden" name="variant_id" id="variantId" value="<?= (int) ($initialVariant['id'] ?? 0) ?>">
                <div class="buy-row">
                    <div class="quantity-control">
                        <button type="button" id="decreaseQty">−</button>
                        <input id="quantity" name="qty" type="number" min="1" max="<?= max(1, $displayStock) ?>" value="1">
                        <button type="button" id="increaseQty">+</button>
                    </div>
                    <button class="buy-button" id="addToCartButton" type="submit" <?= $displayStock <= 0 ? 'disabled' : '' ?>>Thêm vào giỏ hàng</button>
                </div>
            </form>
            <a class="secondary-link" href="#specifications">Xem thông số kỹ thuật</a>
        </div>
    </section>

    <section class="content-grid">
        <article class="panel content-panel">
            <h2>Mô tả sản phẩm</h2>
            <div class="description"><?= !empty($product['description']) ? nl2br(e($product['description'])) : 'Thông tin mô tả đang được cập nhật.' ?></div>
        </article>
        <article class="panel content-panel" id="specifications">
            <h2><?= e($specificationTitle) ?></h2>
            <?php if (!empty($specifications)) : ?>
                <table class="spec-table"><tbody>
                <?php foreach ($specifications as $spec) : $key = mb_strtolower(trim($spec['spec_name']), 'UTF-8'); ?>
                    <tr><th><?= e($specLabels[$key] ?? $spec['spec_name']) ?></th><td><?= e($spec['spec_value']) ?></td></tr>
                <?php endforeach; ?>
                </tbody></table>
            <?php else : ?><p class="text-muted">Thông số kỹ thuật đang được cập nhật.</p><?php endif; ?>
        </article>
    </section>

    <section class="panel reviews-panel" id="reviews">
        <div class="reviews-head">
            <h2>Đánh giá từ khách hàng</h2>
            <div class="reviews-summary">
                <div class="summary-score">
                    <strong><?= number_format((float) ($product['rating'] ?? 0), 1) ?></strong>
                    <div class="stars-gold">
                        <?php
                        $avg = (float) ($product['rating'] ?? 0);
                        for ($i = 1; $i <= 5; $i++) {
                            echo $i <= round($avg) ? '★' : '☆';
                        }
                        ?>
                    </div>
                    <span><?= (int) ($product['review_count'] ?? 0) ?> đánh giá</span>
                </div>
            </div>
        </div>

        <?php $reviews = $reviews ?? []; if (!empty($reviews)) : ?>
            <div class="reviews-list">
                <?php foreach ($reviews as $rev) : ?>
                    <div class="review-card">
                        <div class="review-card__header">
                            <div class="avatar-circle"><?= mb_strtoupper(mb_substr($rev['customer_name'] ?? 'K', 0, 1)) ?></div>
                            <div class="review-author">
                                <strong><?= e($rev['customer_name'] ?? 'Khách hàng') ?></strong>
                                <span class="verified-purchase">✓ Đã mua hàng</span>
                            </div>
                            <span class="review-date"><?= e(formatDateTimeVi($rev['created_at'])) ?></span>
                        </div>
                        <div class="review-card__rating">
                            <?php for ($i = 1; $i <= 5; $i++) : ?>
                                <span class="star-icon <?= $i <= (int) $rev['rating'] ? 'is-filled' : '' ?>">★</span>
                            <?php endfor; ?>
                        </div>
                        <?php if (!empty($rev['comment'])) : ?>
                            <p class="review-card__comment"><?= e($rev['comment']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="no-reviews">
                <p>Chưa có đánh giá nào cho sản phẩm này. Khách hàng sau khi mua hàng thành công có thể gửi đánh giá tại mục Đơn hàng của tôi.</p>
            </div>
        <?php endif; ?>
    </section>

    <?php if (!empty($relatedProducts)) : ?>
        <section class="related">
            <div class="related-head"><h2 class="h4 mb-0">Sản phẩm cùng danh mục</h2><a href="<?= BASE_URL ?>?act=category&amp;slug=<?= urlencode($product['category_slug']) ?>">Xem tất cả →</a></div>
            <div class="related-grid">
                <?php foreach ($relatedProducts as $related) : ?>
                    <a class="related-card" href="<?= BASE_URL ?>?act=product-detail&amp;slug=<?= urlencode($related['slug']) ?>">
                        <div class="related-image"><img src="<?= e(normalizeProductImageUrl($related['thumbnail'] ?? '')) ?>" alt="<?= e($related['name']) ?>"></div>
                        <div class="related-body"><h3><?= e($related['name']) ?></h3><div class="related-price">Từ <?= formatVnd($related['price']) ?></div></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php include './views/components/footer.php'; ?>

<script>
window.VietPhoneProductDetail = <?= json_encode([
    'variants' => $variantsForJs,
    'defaultGalleryImage' => $galleryImages[0] ?? normalizeProductImageUrl($product['thumbnail'] ?? ''),
    'initialColor' => trim((string) ($initialVariant['color'] ?? '')),
    'initialStorage' => trim((string) ($initialVariant['storage'] ?? '')),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script src="<?= BASE_URL ?>assets/js/product-detail-variants.js?v=20260812d"></script>
</body>
</html>
