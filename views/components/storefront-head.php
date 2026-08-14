<?php
$pageTitle = $pageTitle ?? 'VietPhone';
$pageCss = $pageCss ?? [];
$bodyClass = trim((string) ($bodyClass ?? ''));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/storefront-common.css?v=20260812h">
    <?php foreach ($pageCss as $cssFile) : ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/<?= e($cssFile) ?>?v=20260812i">
    <?php endforeach; ?>
</head>
<body<?= $bodyClass !== '' ? ' class="' . e($bodyClass) . '"' : '' ?>>
