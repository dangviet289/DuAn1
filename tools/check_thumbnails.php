<?php
require_once __DIR__ . '/../commons/env.php';
require_once __DIR__ . '/../commons/function.php';

$conn = connectDB();
$stmt = $conn->query('SELECT id, name, thumbnail FROM products');
$products = $stmt->fetchAll();

echo "=== PRODUCTS THUMBNAILS ===\n";
foreach ($products as $p) {
    echo "ID {$p['id']}: {$p['name']}\n";
    echo "  DB Thumbnail: " . var_export($p['thumbnail'], true) . "\n";
    echo "  image_url: " . image_url($p['thumbnail']) . "\n";
    echo "  normalizeProductImageUrl: " . normalizeProductImageUrl($p['thumbnail']) . "\n";
}

$stmt2 = $conn->query('SELECT oi.*, p.thumbnail FROM order_items oi LEFT JOIN products p ON p.id = oi.product_id ORDER BY oi.id DESC LIMIT 10');
echo "\n=== ORDER ITEMS THUMBNAILS ===\n";
foreach ($stmt2->fetchAll() as $item) {
    echo "Order #{$item['order_id']} - Item #{$item['id']}: {$item['product_name']}\n";
    echo "  DB Thumbnail: " . var_export($item['thumbnail'], true) . "\n";
    echo "  image_url: " . image_url($item['thumbnail']) . "\n";
    echo "  normalizeProductImageUrl: " . normalizeProductImageUrl($item['thumbnail']) . "\n";
}
