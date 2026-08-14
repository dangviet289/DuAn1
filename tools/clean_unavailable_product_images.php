<?php

require __DIR__ . '/../commons/env.php';
require __DIR__ . '/../commons/function.php';

$conn = connectDB();
$rows = $conn->query(
    'SELECT pi.id, pi.product_id, p.name, pi.image_url
     FROM product_images pi
     INNER JOIN products p ON p.id = pi.product_id
     ORDER BY pi.product_id, pi.id'
)->fetchAll();

$delete = $conn->prepare('DELETE FROM product_images WHERE id = ?');
$removed = 0;

foreach ($rows as $row) {
    if (isAvailableProductImageUrl((string) $row['image_url'])) {
        continue;
    }

    $delete->execute([(int) $row['id']]);
    echo '[REMOVED] #' . $row['id'] . ' product #' . $row['product_id'] . ' ' . $row['name'] . PHP_EOL;
    echo '          ' . $row['image_url'] . PHP_EOL;
    $removed++;
}

echo PHP_EOL . "Đã xóa {$removed} ảnh không còn tải được khỏi product_images.\n";
