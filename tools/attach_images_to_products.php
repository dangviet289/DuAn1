<?php
/**
 * Script: attach_images_to_products.php
 *
 * Usage:
 *  php tools/attach_images_to_products.php [--dry-run] [--update-variants]
 *
 * Scans `uploads/imageSanPham/<folder>` and attempts to match each folder
 * to a product (by slug or normalized name). Inserts image rows into
 * `product_images` and optionally updates the first variant's `image_url`
 * when `--update-variants` is provided.
 */

require_once __DIR__ . '/../commons/env.php';
require_once __DIR__ . '/../commons/function.php';

function runAttachImages(array $options = []): array
{
    $dryRun = !empty($options['dryRun']);
    $updateVariants = !empty($options['updateVariants']);
    $root = PATH_ROOT;
    $sourceDir = $root . 'uploads/imageSanPham/';

    $out = [];
    if (!is_dir($sourceDir)) {
        $out[] = "Directory not found: $sourceDir";
        return ['output' => $out, 'summary' => null];
    }

    $conn = connectDB();

    // Helper to normalize strings for matching
    $normalize = function (string $s): string {
        $s = trim(mb_strtolower($s));
        $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
        $s = preg_replace('/[^a-z0-9]+/', ' ', $s);
        $s = trim($s);
        $s = preg_replace('/\s+/', '-', $s);
        return $s;
    };

    // Load products
    $products = ['by_slug' => [], 'by_name' => []];
    $stmt = $conn->query('SELECT id, name, slug FROM products');
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $p) {
        $products['by_slug'][trim((string)$p['slug'])] = $p;
        $norm = $normalize((string)$p['name']);
        $products['by_name'][$norm] = $p;
    }

    // Check if product_variants.image_url exists
    try {
        $hasImageColumn = (bool) $conn->query("SHOW COLUMNS FROM product_variants LIKE 'image_url'")->fetchColumn();
    } catch (Throwable $e) {
        $hasImageColumn = false;
    }

    // If user requested variant updates and column missing, create it when not dry-run
    if ($updateVariants && !$hasImageColumn && !$dryRun) {
        $out[] = "product_variants.image_url column not found. Adding column...";
        try {
            $conn->exec(
                "ALTER TABLE product_variants ADD COLUMN image_url VARCHAR(500) NULL DEFAULT NULL AFTER stock"
            );
            $hasImageColumn = true;
            $out[] = "Added product_variants.image_url column.";
        } catch (Throwable $e) {
            $out[] = "Failed to add image_url column: " . $e->getMessage();
            $hasImageColumn = false;
        }
    }

    $summary = ['folders' => 0, 'matched' => 0, 'images_added' => 0, 'variants_updated' => 0, 'skipped' => 0];

    foreach (scandir($sourceDir) as $entry) {
        if ($entry === '.' || $entry === '..') continue;
        $path = $sourceDir . $entry;
        if (!is_dir($path)) continue;
        $summary['folders']++;

        $folderName = $entry;
        $normFolder = $normalize($folderName);

        $matchedProduct = null;

        // 1) try slug exact match
        if (isset($products['by_slug'][$folderName])) {
            $matchedProduct = $products['by_slug'][$folderName];
        }

        // 2) try normalized name exact match
        if ($matchedProduct === null && isset($products['by_name'][$normFolder])) {
            $matchedProduct = $products['by_name'][$normFolder];
        }

        // 3) try contains / partial match
        if ($matchedProduct === null) {
            foreach ($products['by_name'] as $n => $p) {
                if ($n === '') continue;
                if (strpos($normFolder, $n) !== false || strpos($n, $normFolder) !== false) {
                    $matchedProduct = $p;
                    break;
                }
            }
        }

        if ($matchedProduct === null) {
            $out[] = "No product match for folder: $folderName";
            $summary['skipped']++;
            continue;
        }

        $summary['matched']++;
        $productId = (int) $matchedProduct['id'];

        // find current max sort_order
        $orderStmt = $conn->prepare('SELECT COALESCE(MAX(sort_order), 0) AS m FROM product_images WHERE product_id = ?');
        $orderStmt->execute([$productId]);
        $nextOrder = (int) ($orderStmt->fetchColumn() ?: 0) + 1;

        $files = array_values(array_filter(scandir($path), fn($f) => !in_array($f, ['.', '..'])));
        foreach ($files as $file) {
            $full = $path . DIRECTORY_SEPARATOR . $file;
            if (!is_file($full)) continue;
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png','gif','webp','svg'], true)) continue;

            $url = rtrim(BASE_URL, '/') . '/uploads/imageSanPham/' . rawurlencode($folderName) . '/' . rawurlencode($file);

            // skip if already exists
            $check = $conn->prepare('SELECT COUNT(*) FROM product_images WHERE product_id = ? AND image_url = ?');
            $check->execute([$productId, $url]);
            if ($check->fetchColumn() > 0) {
                $out[] = "Skipped existing image for product {$productId}: $file";
                continue;
            }

            $out[] = ($dryRun ? '[DRY] ' : '') . "Add image for product {$productId}: $file";
            if (!$dryRun) {
                $ins = $conn->prepare('INSERT INTO product_images (product_id, image_url, sort_order) VALUES (?, ?, ?)');
                $ins->execute([$productId, $url, $nextOrder]);
                $summary['images_added']++;
                $nextOrder++;
            }

            // optionally update first variant's image_url if column exists
            if ($updateVariants && $hasImageColumn) {
                // find a variant without image_url or first variant
                $vstmt = $conn->prepare('SELECT id, image_url FROM product_variants WHERE product_id = ? ORDER BY id ASC LIMIT 1');
                $vstmt->execute([$productId]);
                $variant = $vstmt->fetch(PDO::FETCH_ASSOC);
                if ($variant) {
                    $vid = (int)$variant['id'];
                    $curr = (string)($variant['image_url'] ?? '');
                    if ($curr === '') {
                        $out[] = ($dryRun ? '[DRY] ' : '') . "Set variant {$vid} image for product {$productId}";
                        if (!$dryRun) {
                            $u = $conn->prepare('UPDATE product_variants SET image_url = ? WHERE id = ?');
                            $u->execute([$url, $vid]);
                            $summary['variants_updated']++;
                        }
                    }
                }
            }
        }
    }

    $out[] = "Summary:";
    $out[] = "  folders scanned: {$summary['folders']}";
    $out[] = "  matched folders: {$summary['matched']}";
    $out[] = "  images added: {$summary['images_added']}";
    $out[] = "  variants updated: {$summary['variants_updated']}";
    $out[] = "  skipped folders: {$summary['skipped']}";

    if ($dryRun) {
        $out[] = "Dry-run mode: no database changes were made.";
    } else {
        $out[] = "Done. Please check the admin UI to verify images.";
    }

    return ['output' => $out, 'summary' => $summary];
}

// If run from CLI, execute with argv options
if (PHP_SAPI === 'cli') {
    $dryRun = in_array('--dry-run', $argv, true);
    $updateVariants = in_array('--update-variants', $argv, true);
    $result = runAttachImages(['dryRun' => $dryRun, 'updateVariants' => $updateVariants]);
    foreach ($result['output'] as $line) {
        fwrite(STDOUT, $line . PHP_EOL);
    }
    exit(0);
}
