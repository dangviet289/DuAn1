<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Không tìm thấy trang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/errors-404.css?v=20260806">
</head>
<body>
    <?php include './views/components/header.php'; ?>
    <main class="not-found">
        <div class="not-found-card">
            <div class="code">404</div>
            <h1 class="h3 mt-3">Không tìm thấy nội dung</h1>
            <p class="text-secondary mt-3 mb-4"><?= e($message ?? 'Trang bạn yêu cầu không tồn tại hoặc đã được di chuyển.') ?></p>
            <a class="btn btn-primary" href="<?= BASE_URL ?>">Quay về trang chủ</a>
        </div>
    </main>
    <?php include './views/components/footer.php'; ?>
</body>
</html>
