<?php

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['SCRIPT_NAME'] = '/DuAn1/index.php';

require __DIR__ . '/../commons/env.php';
require __DIR__ . '/../commons/function.php';

$conn = connectDB();
$update = $conn->prepare('UPDATE products SET thumbnail = ? WHERE id = ?');
$variantUpdate = $conn->prepare('UPDATE product_variants SET image_url = ? WHERE id = ?');

$fixedProducts = 0;
$fixedVariants = 0;

foreach ($conn->query('SELECT id, name, thumbnail FROM products ORDER BY id')->fetchAll() as $product) {
    $normalized = normalizeProductImageUrl($product['thumbnail'] ?? '');
    if ($normalized !== '' && $normalized !== ($product['thumbnail'] ?? '')) {
        $update->execute([$normalized, (int) $product['id']]);
        echo "[PRODUCT] #{$product['id']} {$product['name']} -> {$normalized}\n";
        $fixedProducts++;
    }
}

foreach ($conn->query('SELECT id, image_url FROM product_variants WHERE image_url IS NOT NULL AND image_url != \'\'')->fetchAll() as $variant) {
    $normalized = normalizeProductImageUrl($variant['image_url'] ?? '');
    if ($normalized !== '' && $normalized !== ($variant['image_url'] ?? '')) {
        $variantUpdate->execute([$normalized, (int) $variant['id']]);
        $fixedVariants++;
    }
}

echo "\nDa chuan hoa {$fixedProducts} anh san pham, {$fixedVariants} anh bien the.\n";
