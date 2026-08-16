<?php
$adminPageTitle = $adminPageTitle ?? 'VietPhone Admin';
$adminExtraCss = $adminExtraCss ?? [];
$adminUseBootstrap = $adminUseBootstrap ?? false;
$adminFormPage = $adminFormPage ?? false;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($adminPageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700;800&display=swap" rel="stylesheet">
    <?php if ($adminUseBootstrap) : ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <?php endif; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin-orders-list.css?v=20260811d">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin-layout.css?v=20260811d">
    <?php if ($adminFormPage) : ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin-form.css?v=20260811e">
    <?php endif; ?>
    <?php foreach ($adminExtraCss as $cssUrl) : ?>
        <link rel="stylesheet" href="<?= e($cssUrl) ?>">
    <?php endforeach; ?>
</head>
<body<?= $adminUseBootstrap ? ' class="admin-bootstrap' . ($adminFormPage ? ' admin-form-page' : '') . '"' : ($adminFormPage ? ' class="admin-form-page"' : '') ?>>
