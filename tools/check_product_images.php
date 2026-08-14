<?php
// Localhost-only product images checker
require_once __DIR__ . '/../commons/env.php';
require_once __DIR__ . '/../commons/function.php';

$remote = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
if (!in_array($remote, ['127.0.0.1', '::1', 'localhost'], true)) {
    http_response_code(403);
    echo "Access denied. This tool can only be run from the local machine.";
    exit;
}

$conn = connectDB();

$stmt = $conn->prepare(
    'SELECT p.id AS product_id, p.name AS product_name, p.slug AS product_slug, pi.image_url, pi.sort_order
     FROM product_images pi
     JOIN products p ON p.id = pi.product_id
     ORDER BY p.id ASC, pi.sort_order ASC'
);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$variantsStmt = $conn->prepare('SELECT id, product_id, image_url FROM product_variants WHERE image_url IS NOT NULL AND image_url != ""');
$variantsStmt->execute();
$variantRows = $variantsStmt->fetchAll(PDO::FETCH_ASSOC);

$variantsByProduct = [];
foreach ($variantRows as $v) {
    $variantsByProduct[(int)$v['product_id']][] = $v;
}

$products = [];
foreach ($rows as $r) {
    $pid = (int)$r['product_id'];
    if (!isset($products[$pid])) {
        $products[$pid] = ['name' => $r['product_name'], 'slug' => $r['product_slug'], 'images' => []];
    }
    $products[$pid]['images'][] = $r['image_url'];
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Check Product Images</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;margin:20px}
        .product{display:inline-block;width:220px;margin:8px;vertical-align:top}
        .thumb{width:200px;height:200px;object-fit:cover;border:1px solid #ddd;padding:4px;background:#fff}
        .meta{font-size:13px;margin-top:6px}
        .small{font-size:12px;color:#666}
    </style>
</head>
<body>
    <h2>Product Images Checker</h2>
    <p>Products with images found: <?= count($products) ?></p>
    <div>
    <?php foreach ($products as $pid => $p): ?>
        <div class="product">
            <div><strong><?= htmlentities($p['name']) ?></strong></div>
            <?php if (!empty($p['images'])): ?>
                <?php foreach ($p['images'] as $img): ?>
                    <div><img class="thumb" src="<?= htmlentities($img) ?>" alt="" loading="lazy"></div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="small">No images</div>
            <?php endif; ?>
            <?php if (!empty($variantsByProduct[$pid])): ?>
                <div class="meta">Variants:</div>
                <?php foreach ($variantsByProduct[$pid] as $v): ?>
                    <div class="small"><img src="<?= htmlentities($v['image_url']) ?>" style="width:48px;height:48px;object-fit:cover"> Variant #<?= (int)$v['id'] ?></div>
                <?php endforeach; ?>
            <?php endif; ?>
            <div class="meta"><a href="<?= BASE_URL ?>?act=product-detail&slug=<?= urlencode($p['slug']) ?>" target="_blank">Open product page</a></div>
        </div>
    <?php endforeach; ?>
    </div>
</body>
</html>
