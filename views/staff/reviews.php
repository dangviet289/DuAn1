<?php
if (empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '?act=login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhân viên · Danh sách đánh giá</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/staff-reviews.css?v=20260806">
</head>
<body>
    <div class="panel">
        <?php require __DIR__ . '/_flash.php'; ?>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>⭐ Danh sách đánh giá</h2>
            <a href="<?= BASE_URL ?>?act=staff-dashboard" class="btn btn-outline-secondary">← Quay lại</a>
        </div>

        <?php if (!empty($reviews)) : ?>
            <?php foreach ($reviews as $review) : ?>
                <div class="review-card">
                    <div class="row">
                        <div class="col-md-8">
                            <h5><?= e($review['product_name'] ?? 'Sản phẩm không xác định') ?></h5>
                            <p class="text-muted mb-2">Từ: <strong><?= e($review['user_name'] ?? 'Khách ẩn danh') ?></strong></p>
                            <p class="mb-2">
                                <span class="stars">
                                    <?php for ($i = 0; $i < $review['rating']; $i++) : ?>
                                        ★
                                    <?php endfor; ?>
                                    <?php for ($i = $review['rating']; $i < 5; $i++) : ?>
                                        ☆
                                    <?php endfor; ?>
                                </span>
                            </p>
                            <p><?= e($review['comment'] ?? 'Không có bình luận') ?></p>
                        </div>
                        <div class="col-md-4 text-end">
                            <small class="text-muted"><?= date('d/m/Y H:i', strtotime($review['created_at'])) ?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <div class="alert alert-info">Chưa có đánh giá nào trong hệ thống.</div>
        <?php endif; ?>
    </div>
</body>
</html>
