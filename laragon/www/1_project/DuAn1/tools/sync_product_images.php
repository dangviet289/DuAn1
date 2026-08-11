<?php

require __DIR__ . '/../commons/env.php';
require __DIR__ . '/../commons/function.php';

$imageDir = PATH_ROOT . 'uploads/imageSanPham/';
$files = array_values(array_filter(scandir($imageDir), static fn($f) => !in_array($f, ['.', '..'], true)));

$manualMap = [
    'iPhone 15 Pro Max' => 'iPhone 15 Pro Max titan xanh.webp',
    'Samsung Galaxy S24' => 'Samsung Galaxy S24 xam titan',
    'MacBook Air M2' => 'MacBook Air 15 inch M3.webp',
    'MacBook Pro 14 M3' => 'MacBook Pro 16 inch M3 Max.webp',
    'Xiaomi 14' => 'Xiaomi 14 Pro.webp',
];

$restoreThumbnail = [
    7 => 'https://cdn.tgdd.vn/Products/Images/42/samsung-s23-ultra.jpg',
    8 => 'https://cdn.tgdd.vn/Products/Images/42/samsung-a55.jpg',
    13 => 'https://cdn.tgdd.vn/Products/Images/42/redmi-note-13-pro.jpg',
    23 => 'https://cdn.tgdd.vn/Products/Images/44/asus-rog-strix-g16.jpg',
];

function normalizeName(string $value): string
{
    $value = mb_strtolower(trim($value), 'UTF-8');
    $value = preg_replace('/[^a-z0-9\x{00C0}-\x{1EF9}]+/u', '', $value) ?? '';

    return $value;
}

function findBestImage(string $productName, array $files, array $manualMap): ?string
{
    if (isset($manualMap[$productName]) && in_array($manualMap[$productName], $files, true)) {
        return $manualMap[$productName];
    }

    $productNorm = normalizeName($productName);
    $bestFile = null;
    $bestLen = 0;

    foreach ($files as $file) {
        $fileNorm = normalizeName(pathinfo($file, PATHINFO_FILENAME));

        if ($fileNorm === $productNorm) {
            return $file;
        }

        $isPrefixMatch = str_starts_with($fileNorm, $productNorm) || str_starts_with($productNorm, $fileNorm);
        if (!$isPrefixMatch) {
            continue;
        }

        $overlap = min(mb_strlen($productNorm, 'UTF-8'), mb_strlen($fileNorm, 'UTF-8'));
        if ($overlap > $bestLen) {
            $bestLen = $overlap;
            $bestFile = $file;
        }
    }

    return $bestFile;
}

function imageUrl(string $filename): string
{
    return BASE_URL . 'uploads/imageSanPham/' . rawurlencode($filename);
}

$conn = connectDB();
$update = $conn->prepare('UPDATE products SET thumbnail = ? WHERE id = ?');

foreach ($restoreThumbnail as $id => $url) {
    $update->execute([$url, $id]);
    echo "[RESTORE] #{$id}\n";
}

$products = $conn->query('SELECT id, name FROM products ORDER BY id')->fetchAll();
$updated = 0;

foreach ($products as $product) {
    if (isset($restoreThumbnail[(int) $product['id']])) {
        continue;
    }

    $match = findBestImage($product['name'], $files, $manualMap);
    if ($match === null) {
        continue;
    }

    $update->execute([imageUrl($match), (int) $product['id']]);
    echo "[OK] #{$product['id']} {$product['name']} => {$match}\n";
    $updated++;
}

echo "\nCập nhật thêm {$updated} sản phẩm từ imageSanPham.\n";
