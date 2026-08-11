<?php
$variants = array_values($variants ?? []);

$galleryImages = [];
if (!empty($product['thumbnail'])) {
    $galleryImages[] = $product['thumbnail'];
}
foreach (($images ?? []) as $image) {
    if (!empty($image['image_url']) && !in_array($image['image_url'], $galleryImages, true)) {
        $galleryImages[] = $image['image_url'];
    }
}
foreach ($variants as $variant) {
    $variantImage = trim((string) ($variant['image_url'] ?? ''));
    if ($variantImage !== '' && !in_array($variantImage, $galleryImages, true)) {
        $galleryImages[] = $variantImage;
    }
}

$initialVariant = null;
foreach ($variants as $variant) {
    if ((int) ($variant['stock'] ?? 0) > 0) {
        $initialVariant = $variant;
        break;
    }
}
$initialVariant = $initialVariant ?? ($variants[0] ?? null);
$displayPrice = $initialVariant ? (float) $initialVariant['price'] : (float) ($product['sale_price'] ?: $product['price']);
$displayStock = $initialVariant ? (int) $initialVariant['stock'] : (int) ($product['stock'] ?? 0);
$initialGalleryImage = trim((string) ($initialVariant['image_url'] ?? ''));
if ($initialGalleryImage === '') {
    $initialGalleryImage = $galleryImages[0] ?? '';
}

$colors = [];
$storages = [];
foreach ($variants as $variant) {
    $color = trim((string) ($variant['color'] ?? ''));
    $storage = trim((string) ($variant['storage'] ?? ''));
    if ($color !== '' && !in_array($color, $colors, true)) $colors[] = $color;
    if ($storage !== '' && !in_array($storage, $storages, true)) $storages[] = $storage;
}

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
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/products-detail.css?v=20260806">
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
                <div class="section-label">Chọn màu</div>
                <div class="option-list" id="colorOptions">
                    <?php foreach ($colors as $color) : ?><button class="option-button" type="button" data-color="<?= e($color) ?>"><?= e($color) ?></button><?php endforeach; ?>
                </div>

                <div class="section-label">Chọn dung lượng</div>
                <div class="option-list" id="storageOptions">
                    <?php foreach ($storages as $storage) : ?><button class="option-button" type="button" data-storage="<?= e($storage) ?>"><?= e($storage) ?></button><?php endforeach; ?>
                </div>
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

    <?php if (!empty($relatedProducts)) : ?>
        <section class="related">
            <div class="related-head"><h2 class="h4 mb-0">Sản phẩm cùng danh mục</h2><a href="<?= BASE_URL ?>?act=category&amp;slug=<?= urlencode($product['category_slug']) ?>">Xem tất cả →</a></div>
            <div class="related-grid">
                <?php foreach ($relatedProducts as $related) : ?>
                    <a class="related-card" href="<?= BASE_URL ?>?act=product-detail&amp;slug=<?= urlencode($related['slug']) ?>">
                        <div class="related-image"><img src="<?= e($related['thumbnail'] ?? '') ?>" alt="<?= e($related['name']) ?>"></div>
                        <div class="related-body"><h3><?= e($related['name']) ?></h3><div class="related-price">Từ <?= formatVnd($related['price']) ?></div></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php include './views/components/footer.php'; ?>

<script>
document.querySelectorAll('.gallery-thumb').forEach(function (button) {
    button.addEventListener('click', function () {
        document.querySelectorAll('.gallery-thumb').forEach(function (item) { item.classList.remove('is-active'); });
        button.classList.add('is-active');
        document.getElementById('mainProductImage').src = button.dataset.image;
    });
});

const variants = <?= json_encode($variants, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const formatter = new Intl.NumberFormat('vi-VN');
let selectedColor = <?= json_encode((string) ($initialVariant['color'] ?? ''), JSON_UNESCAPED_UNICODE) ?>;
let selectedStorage = <?= json_encode((string) ($initialVariant['storage'] ?? ''), JSON_UNESCAPED_UNICODE) ?>;

function findVariant(color, storage) {
    return variants.find(function (variant) { return variant.color === color && variant.storage === storage; }) || null;
}

function variantsForColor(color) {
    return variants.filter(function (variant) { return variant.color === color; });
}

function updateSelection() {
    document.querySelectorAll('[data-color]').forEach(function (button) {
        button.classList.toggle('is-active', button.dataset.color === selectedColor);
    });

    const availableForColor = variantsForColor(selectedColor);
    document.querySelectorAll('[data-storage]').forEach(function (button) {
        const match = availableForColor.find(function (variant) { return variant.storage === button.dataset.storage; });
        button.disabled = !match;
        button.classList.toggle('is-active', button.dataset.storage === selectedStorage && !!match);
    });

    let variant = findVariant(selectedColor, selectedStorage);
    if (!variant && availableForColor.length) {
        variant = availableForColor.find(function (item) { return Number(item.stock) > 0; }) || availableForColor[0];
        selectedStorage = variant.storage;
        document.querySelectorAll('[data-storage]').forEach(function (button) {
            button.classList.toggle('is-active', button.dataset.storage === selectedStorage && !button.disabled);
        });
    }

    if (!variant) return;
    const stock = Number(variant.stock || 0);
    document.getElementById('variantId').value = variant.id;
    document.getElementById('displayPrice').textContent = formatter.format(Number(variant.price)) + 'đ';
    document.getElementById('variantSku').textContent = 'SKU: ' + (variant.sku || 'Đang cập nhật');
    if (variant.image_url) {
        document.getElementById('mainProductImage').src = variant.image_url;
        document.querySelectorAll('.gallery-thumb').forEach(function (item) {
            item.classList.toggle('is-active', item.dataset.image === variant.image_url);
        });
    }
    document.getElementById('quantity').max = Math.max(1, stock);
    if (Number(document.getElementById('quantity').value) > stock && stock > 0) document.getElementById('quantity').value = stock;

    const availability = document.getElementById('availability');
    availability.classList.toggle('is-empty', stock <= 0);
    availability.innerHTML = '<span>' + (stock > 0 ? '✓' : '!') + '</span><span>' + (stock > 0 ? 'Phiên bản này còn ' + stock + ' sản phẩm' : 'Phiên bản này đang tạm hết hàng') + '</span>';
    document.getElementById('addToCartButton').disabled = stock <= 0;
}

document.querySelectorAll('[data-color]').forEach(function (button) {
    button.addEventListener('click', function () {
        selectedColor = button.dataset.color;
        const available = variantsForColor(selectedColor);
        const current = findVariant(selectedColor, selectedStorage);
        if (!current && available.length) selectedStorage = (available.find(function (item) { return Number(item.stock) > 0; }) || available[0]).storage;
        updateSelection();
    });
});

document.querySelectorAll('[data-storage]').forEach(function (button) {
    button.addEventListener('click', function () {
        if (button.disabled) return;
        selectedStorage = button.dataset.storage;
        updateSelection();
    });
});

document.getElementById('decreaseQty').addEventListener('click', function () {
    const input = document.getElementById('quantity');
    input.value = Math.max(1, Number(input.value || 1) - 1);
});
document.getElementById('increaseQty').addEventListener('click', function () {
    const input = document.getElementById('quantity');
    input.value = Math.min(Number(input.max || 1), Number(input.value || 1) + 1);
});

if (variants.length) updateSelection();
</script>
</body>
</html>
