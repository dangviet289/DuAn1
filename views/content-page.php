<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page['title']) ?> - VietPhone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/content-page.css?v=20260806">
</head>
<body>
<?php include './views/components/header.php'; ?>
<main class="content-shell">
    <nav class="page-breadcrumb"><a href="<?= BASE_URL ?>">Trang chủ</a><span>/</span><span><?= e($page['title']) ?></span></nav>
    <header class="content-hero"><span>VietPhone hỗ trợ</span><h1><?= e($page['title']) ?></h1><p><?= e($page['intro']) ?></p></header>
    <div class="content-sections">
        <?php foreach ($page['sections'] as [$sectionTitle, $sectionContent]) : ?><section><h2><?= e($sectionTitle) ?></h2><p><?= e($sectionContent) ?></p></section><?php endforeach; ?>
    </div>
    <aside class="content-contact"><div><strong>Bạn vẫn cần hỗ trợ?</strong><span>Liên hệ với VietPhone để được giải đáp.</span></div><a href="tel:18002044">Gọi 1800.2044</a></aside>
</main>
<?php include './views/components/footer.php'; ?>
</body>
</html>
