<?php
// Localhost-only debug page: render product images as data-URI to verify availability
require_once __DIR__ . '/../commons/env.php';
require_once __DIR__ . '/../commons/function.php';

$remote = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
if (!in_array($remote, ['127.0.0.1', '::1', 'localhost'], true)) {
    http_response_code(403);
    echo "Access denied. This tool can only be run from the local machine.";
    exit;
}

function resolveLocalPathFlexible(string $url): ?string
{
    $url = trim($url);
    if ($url === '') {
        return null;
    }

    // Try productImageUrlToLocalPath first
    $p = productImageUrlToLocalPath($url);
    if ($p !== null && is_file($p)) {
        return $p;
    }

    // If URL is a relative uploads path
    $candidates = [];
    if (str_starts_with($url, '/')) {
        $candidates[] = PATH_ROOT . ltrim($url, '/');
    }
    if (str_starts_with($url, 'uploads/')) {
        $candidates[] = PATH_ROOT . $url;
    }

    // If URL contains BASE_URL, map to PATH_ROOT
    if (str_starts_with($url, BASE_URL)) {
        $relative = ltrim(substr($url, strlen(BASE_URL)), '/');
        $candidates[] = PATH_ROOT . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    }

    // Try decode variants
    $candidates[] = PATH_ROOT . rawurldecode(ltrim($url, '/'));

    foreach ($candidates as $cand) {
        if (is_file($cand)) {
            return $cand;
        }
    }

    return null;
}

function getMimeType(string $path): string
{
    if (function_exists('mime_content_type')) {
        $m = mime_content_type($path);
        if ($m) {
            return $m;
        }
    }
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    return match ($ext) {
        'png' => 'image/png',
        'jpg', 'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
        default => 'application/octet-stream',
    };
}

$conn = connectDB();

$limit = 200;
$stmt = $conn->prepare('SELECT id, product_id, image_url FROM product_images ORDER BY product_id LIMIT ?');
$stmt->bindValue(1, (int) $limit, PDO::PARAM_INT);
$stmt->execute();
$images = $stmt->fetchAll();

$stmt2 = $conn->prepare('SELECT id, slug, thumbnail FROM products WHERE thumbnail IS NOT NULL AND thumbnail != "" LIMIT ?');
$stmt2->bindValue(1, (int) $limit, PDO::PARAM_INT);
$stmt2->execute();
$productsWithThumb = $stmt2->fetchAll();

?><!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Debug Render Product Images</title>
    <style>body{font-family:Arial,Helvetica,sans-serif;margin:16px} img{max-width:200px;max-height:150px;border:1px solid #ccc;padding:4px;margin:6px;background:#fff} .row{margin-bottom:18px;padding:8px;border-bottom:1px dashed #ddd}</style>
    </head>
<body>
    <h2>Debug Render Product Images</h2>
    <p>Base URL: <?= htmlentities(BASE_URL) ?> — Showing up to <?= $limit ?> rows from <strong>product_images</strong> and product thumbnails.</p>

    <h3>Product images (product_images)</h3>
    <?php if (empty($images)) : ?>
        <p>No rows in product_images.</p>
    <?php else : ?>
        <?php foreach ($images as $row) :
            $url = (string) ($row['image_url'] ?? '');
            $local = resolveLocalPathFlexible($url);
            $exists = $local !== null && is_file($local);
        ?>
            <div class="row">
                <div><strong>id:</strong> <?= (int) $row['id'] ?> — <strong>product_id:</strong> <?= (int) $row['product_id'] ?></div>
                <div style="font-size:13px;word-break:break-all"><strong>image_url:</strong> <?= htmlentities($url) ?></div>
                <div style="font-size:13px;"><strong>local path:</strong> <?= $local ? htmlentities($local) : '<em>not resolved</em>' ?></div>
                <div style="margin-top:6px">
                    <?php if ($exists) :
                        $mime = getMimeType($local);
                        $data = base64_encode(file_get_contents($local));
                        $src = 'data:' . $mime . ';base64,' . $data;
                    ?>
                        <img src="<?= $src ?>" alt="">
                        <div style="font-size:12px;color:green">File exists — embedded as data-URI</div>
                    <?php else : ?>
                        <div style="font-size:12px;color:red">File not found on disk.</div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <h3>Products with thumbnail</h3>
    <?php if (empty($productsWithThumb)) : ?>
        <p>No product thumbnails found.</p>
    <?php else : ?>
        <?php foreach ($productsWithThumb as $p) :
            $url = (string) ($p['thumbnail'] ?? '');
            $local = resolveLocalPathFlexible($url);
            $exists = $local !== null && is_file($local);
        ?>
            <div class="row">
                <div><strong>product id:</strong> <?= (int) $p['id'] ?> — <strong>slug:</strong> <?= htmlentities($p['slug']) ?></div>
                <div style="font-size:13px;word-break:break-all"><strong>thumbnail:</strong> <?= htmlentities($url) ?></div>
                <div style="font-size:13px;"><strong>local path:</strong> <?= $local ? htmlentities($local) : '<em>not resolved</em>' ?></div>
                <div style="margin-top:6px">
                    <?php if ($exists) :
                        $mime = getMimeType($local);
                        $data = base64_encode(file_get_contents($local));
                        $src = 'data:' . $mime . ';base64,' . $data;
                    ?>
                        <img src="<?= $src ?>" alt="">
                        <div style="font-size:12px;color:green">File exists — embedded as data-URI</div>
                    <?php else : ?>
                        <div style="font-size:12px;color:red">File not found on disk.</div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
