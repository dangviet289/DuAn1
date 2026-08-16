<?php
// Localhost-only viewer to directly show files under uploads/imageSanPham
require_once __DIR__ . '/../commons/env.php';
require_once __DIR__ . '/../commons/function.php';

$remote = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
if (!in_array($remote, ['127.0.0.1', '::1', 'localhost'], true)) {
    http_response_code(403);
    echo "Access denied. This tool can only be run from the local machine.";
    exit;
}

$baseDir = PATH_ROOT . 'uploads/imageSanPham/';
if (!is_dir($baseDir)) {
    echo "Directory not found: uploads/imageSanPham/";
    exit;
}

$folders = array_values(array_filter(scandir($baseDir), fn($f) => $f !== '.' && $f !== '..' && is_dir($baseDir . $f)));

?><!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Image Folder Viewer</title>
    <style>body{font-family:Arial,Helvetica,sans-serif;margin:20px} .folder{margin-bottom:24px} img{max-width:200px;max-height:200px;margin:6px;border:1px solid #ccc;padding:4px;background:#fff}</style>
</head>
<body>
    <h2>uploads/imageSanPham/ Viewer</h2>
    <p>Base URL: <?= htmlentities(BASE_URL) ?></p>
    <?php foreach ($folders as $folder):
        $dir = $baseDir . $folder . DIRECTORY_SEPARATOR;
        $files = array_values(array_filter(scandir($dir), fn($f) => is_file($dir . $f)));
    ?>
    <div class="folder">
        <h3><?= htmlentities($folder) ?></h3>
        <div class="files">
            <?php foreach ($files as $file):
                $plainUrl = BASE_URL . 'uploads/imageSanPham/' . $folder . '/' . $file;
                $encUrl = rtrim(BASE_URL, '/') . '/uploads/imageSanPham/' . rawurlencode($folder) . '/' . rawurlencode($file);
            ?>
                <div style="display:inline-block;text-align:center;width:220px;vertical-align:top">
                    <div>Plain URL</div>
                    <a href="<?= htmlentities($plainUrl) ?>" target="_blank"><img src="<?= htmlentities($plainUrl) ?>" alt=""></a>
                    <div style="font-size:12px;word-break:break-all;"><?= htmlentities($plainUrl) ?></div>

                    <div style="margin-top:6px">Encoded URL</div>
                    <a href="<?= htmlentities($encUrl) ?>" target="_blank"><img src="<?= htmlentities($encUrl) ?>" alt=""></a>
                    <div style="font-size:12px;word-break:break-all;"><?= htmlentities($encUrl) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>
</body>
</html>
