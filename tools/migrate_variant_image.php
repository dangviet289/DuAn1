<?php

require __DIR__ . '/../commons/env.php';
require __DIR__ . '/../commons/function.php';

$conn = connectDB();
$columns = $conn->query('SHOW COLUMNS FROM product_variants')->fetchAll(PDO::FETCH_COLUMN);
$hasImageUrl = in_array('image_url', $columns, true);

if (!$hasImageUrl) {
    $conn->exec(
        'ALTER TABLE product_variants
         ADD COLUMN image_url VARCHAR(500) NULL DEFAULT NULL AFTER stock'
    );
    echo "Added product_variants.image_url\n";
} else {
    echo "product_variants.image_url already exists\n";
}
