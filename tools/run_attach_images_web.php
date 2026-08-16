<?php
// Web runner for attaching images. Only allow localhost access.
require_once __DIR__ . '/../commons/env.php';
require_once __DIR__ . '/../commons/function.php';
require_once __DIR__ . '/attach_images_to_products.php';

$remote = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
if (!in_array($remote, ['127.0.0.1', '::1', 'localhost'], true)) {
    http_response_code(403);
    echo "Access denied. This tool can only be run from the local machine.\n";
    exit;
}

$message = null;
$output = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dryRun = !empty($_POST['dry_run']);
    $updateVariants = !empty($_POST['update_variants']);
    $result = runAttachImages(['dryRun' => $dryRun, 'updateVariants' => $updateVariants]);
    $output = $result['output'];
    $message = $dryRun ? 'Dry-run completed.' : 'Operation completed.';
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Attach Images Runner</title>
    <style>body{font-family:Arial,Helvetica,sans-serif;margin:20px}pre{background:#f6f8fa;padding:12px;border-radius:6px}</style>
 </head>
<body>
    <h2>Attach Images to Products</h2>
    <p>Source: <strong>uploads/imageSanPham/</strong></p>
    <form method="post">
        <label><input type="checkbox" name="dry_run" checked> Dry run (no DB changes)</label><br>
        <label><input type="checkbox" name="update_variants"> Update product_variants.image_url (will ALTER TABLE if needed)</label><br><br>
        <button type="submit">Run</button>
    </form>

    <?php if ($message) : ?>
        <h3><?= htmlentities($message) ?></h3>
        <pre><?php foreach ($output as $line) { echo htmlentities($line) . "\n"; } ?></pre>
    <?php endif; ?>
</body>
</html>
