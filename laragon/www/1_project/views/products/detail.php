<?php
$galleryImages = [];
if (!empty($product['thumbnail'])) {
    $galleryImages[] = $product['thumbnail'];
}
foreach (($images ?? []) as $image) {
    if (!empty($image['image_url']) && !in_array($image['image_url'], $galleryImages, true)) {
        $galleryImages[] = $image['image_url'];
    }
}

$variants = array_values($variants ?? []);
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
    <style>
        :root { --primary:#FD8201; --primary-soft:#FFF5EC; --ink:#0f172a; --muted:#64748b; --line:#e5eaf1; --bg:#f7f9fc; --danger:#ef4444; --success:#059669; }
        * { box-sizing:border-box; }
        body { margin:0; color:var(--ink); background:var(--bg); font-family:'Plus Jakarta Sans',system-ui,sans-serif; }
        button,input { font:inherit; }
        .detail-shell { width:min(1180px,calc(100% - 32px)); margin:auto; padding:26px 0 70px; }
        .breadcrumb-custom { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:22px; color:var(--muted); font-size:13px; }
        .breadcrumb-custom a { color:inherit; text-decoration:none; }
        .product-main { display:grid; grid-template-columns:minmax(0,1.05fr) minmax(360px,.95fr); gap:28px; align-items:start; }
        .panel { border:1px solid var(--line); border-radius:22px; background:#fff; box-shadow:0 10px 30px rgba(15,23,42,.04); }
        .gallery { padding:22px; }
        .gallery-main { display:grid; place-items:center; aspect-ratio:1/.82; overflow:hidden; border-radius:17px; background:linear-gradient(145deg,#fff,#f5f7fb); }
        .gallery-main img { width:100%; height:100%; padding:30px; object-fit:contain; }
        .gallery-thumbs { display:grid; grid-template-columns:repeat(5,1fr); gap:10px; margin-top:14px; }
        .gallery-thumb { aspect-ratio:1; padding:7px; overflow:hidden; border:1px solid var(--line); border-radius:12px; background:#fff; cursor:pointer; }
        .gallery-thumb.is-active { border:2px solid var(--primary); background:var(--primary-soft); }
        .gallery-thumb img { width:100%; height:100%; object-fit:contain; }
        .product-info { padding:28px; }
        .meta { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:14px; }
        .pill { display:inline-flex; align-items:center; min-height:28px; padding:0 10px; border-radius:999px; background:var(--primary-soft); color:var(--primary); font-size:11px; font-weight:800; }
        h1 { margin:0; font-size:clamp(25px,3vw,36px); line-height:1.2; letter-spacing:-1px; }
        .rating { display:flex; flex-wrap:wrap; gap:9px; margin:15px 0 20px; color:var(--muted); font-size:13px; }
        .stars { color:#f59e0b; }
        .price-row { padding:18px 20px; border-radius:15px; background:#f8fafc; }
        .price-current { color:var(--danger); font-size:29px; font-weight:800; }
        .variant-sku { margin-top:4px; color:var(--muted); font-size:12px; }
        .description-short { margin:20px 0; color:#475569; font-size:14px; line-height:1.75; }
        .section-label { margin:18px 0 10px; font-size:13px; font-weight:800; }
        .option-list { display:flex; flex-wrap:wrap; gap:9px; }
        .option-button { min-width:92px; padding:10px 14px; border:1px solid var(--line); border-radius:11px; background:#fff; color:#334155; font-size:13px; font-weight:700; cursor:pointer; }
        .option-button:hover,.option-button.is-active { border-color:#818cf8; background:var(--primary-soft); color:var(--primary); }
        .option-button:disabled { opacity:.4; cursor:not-allowed; text-decoration:line-through; background:#f8fafc; }
        .availability { display:flex; gap:10px; margin-top:18px; padding:13px 15px; border-radius:12px; color:var(--success); background:#ecfdf5; font-size:13px; font-weight:700; }
        .availability.is-empty { color:#dc2626; background:#fef2f2; }
        .buy-row { display:grid; grid-template-columns:120px 1fr; gap:10px; margin-top:16px; }
        .quantity-control { display:grid; grid-template-columns:36px 1fr 36px; min-height:48px; border:1px solid var(--line); border-radius:12px; overflow:hidden; }
        .quantity-control button { border:0; background:#f8fafc; font-weight:800; }
        .quantity-control input { width:100%; border:0; text-align:center; outline:0; }
        .buy-button { min-height:48px; border:0; border-radius:12px; color:#fff; background:var(--primary); font-size:14px; font-weight:800; }
        .buy-button:disabled { opacity:.45; cursor:not-allowed; }
        .secondary-link { display:block; margin-top:10px; padding:12px; border:1px solid var(--primary); border-radius:12px; color:var(--primary); text-align:center; text-decoration:none; font-size:13px; font-weight:800; }
        .content-grid { display:grid; grid-template-columns:1.15fr .85fr; gap:24px; margin-top:26px; align-items:start; }
        .content-panel { padding:26px; }
        .content-panel h2 { margin:0 0 18px; font-size:21px; }
        .description { color:#475569; line-height:1.8; font-size:14px; }
        .spec-table { width:100%; border-collapse:collapse; overflow:hidden; border-radius:14px; }
        .spec-table tr { border-bottom:1px solid var(--line); }
        .spec-table th,.spec-table td { padding:13px 14px; text-align:left; font-size:13px; }
        .spec-table th { width:38%; color:#475569; background:#f8fafc; }
        .related { margin-top:34px; }
        .related-head { display:flex; justify-content:space-between; align-items:end; margin-bottom:18px; }
        .related-head a { color:var(--primary); text-decoration:none; font-weight:800; font-size:13px; }
        .related-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:18px; }
        .related-card { overflow:hidden; border:1px solid var(--line); border-radius:17px; background:#fff; color:inherit; text-decoration:none; }
        .related-image { aspect-ratio:1; padding:20px; background:#f8fafc; }
        .related-image img { width:100%; height:100%; object-fit:contain; }
        .related-body { padding:14px; }
        .related-body h3 { min-height:40px; margin:0 0 10px; font-size:14px; }
        .related-price { color:var(--danger); font-weight:800; }
        @media(max-width:900px){ .product-main,.content-grid{grid-template-columns:1fr}.related-grid{grid-template-columns:repeat(2,1fr)} }
        @media(max-width:560px){ .detail-shell{width:calc(100% - 24px)}.gallery,.product-info,.content-panel{padding:16px}.buy-row{grid-template-columns:1fr}.related-grid{gap:12px} }
    </style>
</head>
<body>
<?php include './views/components/navbar.php'; ?>
<main class="detail-shell">
    <nav class="breadcrumb-custom">
        <a href="<?= BASE_URL ?>">Trang chủ</a><span>/</span>
        <a href="<?= BASE_URL ?>?act=category&amp;slug=<?= urlencode($product['category_slug']) ?>"><?= e($product['category_name']) ?></a><span>/</span>
        <span><?= e($product['name']) ?></span>
    </nav>

    <section class="product-main">
        <div class="panel gallery">
            <div class="gallery-main"><img id="mainProductImage" src="<?= e($galleryImages[0] ?? '') ?>" alt="<?= e($product['name']) ?>"></div>
            <?php if (count($galleryImages) > 1) : ?>
                <div class="gallery-thumbs">
                    <?php foreach ($galleryImages as $index => $url) : ?>
                        <button class="gallery-thumb <?= $index === 0 ? 'is-active' : '' ?>" type="button" data-image="<?= e($url) ?>"><img src="<?= e($url) ?>" alt=""></button>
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
