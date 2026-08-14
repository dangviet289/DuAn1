<?php
// Localhost-only tool to set a local image file for a product_images row
require_once __DIR__ . '/../commons/env.php';
require_once __DIR__ . '/../commons/function.php';

$remote = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
if (!in_array($remote, ['127.0.0.1', '::1', 'localhost'], true)) {
    http_response_code(403);
    echo "Access denied. This tool can only be run from the local machine.";
    exit;
}

$imageId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$local = isset($_GET['file']) ? trim($_GET['file']) : '';
$apply = isset($_GET['apply']) && in_array($_GET['apply'], ['1','true','yes'], true);

if (!$imageId || $local === '') {
    echo "Usage: ?id=<product_images.id>&file=<relative/path/under/uploads/...>&apply=1\n";
    echo "Example: tools/set_local_image.php?id=1&file=uploads/products/my.jpg&apply=1";
    exit;
}

// Resolve file path
$candidate = PATH_ROOT . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $local), DIRECTORY_SEPARATOR);
if (!is_file($candidate)) {
    echo "File not found: " . htmlentities($candidate);
    exit;
}

$newUrl = rtrim(BASE_URL, '/') . '/' . ltrim(str_replace('\\', '/', $local), '/');

echo "Dry-run: would update product_images.id={$imageId} -> {$newUrl}<br>";
if ($apply) {
    $conn = connectDB();
    $stmt = $conn->prepare('UPDATE product_images SET image_url = ? WHERE id = ?');
    $stmt->execute([$newUrl, $imageId]);
    echo "Applied: product_images.id={$imageId} updated.<br>";

    // Optionally update product thumbnail and variant (if requested)
    if (isset($_GET['update_product']) && in_array($_GET['update_product'], ['1','yes','true'], true)) {
        // find product_id
        $stmt2 = $conn->prepare('SELECT product_id FROM product_images WHERE id = ? LIMIT 1');
        $stmt2->execute([$imageId]);
        $row = $stmt2->fetch();
        if ($row && !empty($row['product_id'])) {
            $pid = (int) $row['product_id'];
            $up = $conn->prepare('UPDATE products SET thumbnail = ? WHERE id = ?');
            $up->execute([$newUrl, $pid]);
            echo "Also updated products.id={$pid} thumbnail.<br>";
        }
    }
}
