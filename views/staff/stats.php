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
    <title>Nhân viên · Thống kê</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/staff-stats.css?v=20260806">
</head>
<body>
    <div class="panel">
        <?php require __DIR__ . '/_flash.php'; ?>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>📊 Thống kê tổng quan</h2>
            <a href="<?= BASE_URL ?>?act=staff-dashboard" class="btn btn-outline-secondary">← Quay lại</a>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="stat-card orders">
                    <div class="stat-value"><?= $totalOrders ?></div>
                    <div class="stat-label">Tổng đơn hàng</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card customers">
                    <div class="stat-value"><?= $totalCustomers ?></div>
                    <div class="stat-label">Khách hàng</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card products">
                    <div class="stat-value"><?= $totalProducts ?></div>
                    <div class="stat-label">Sản phẩm</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card revenue">
                    <div class="stat-value"><?= number_format($totalRevenue, 0, ',', '.') ?> đ</div>
                    <div class="stat-label">Doanh thu</div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <form method="post" action="<?= BASE_URL ?>?act=logout" class="d-inline">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button type="submit" class="btn btn-outline-danger">Đăng xuất</button>
            </form>
        </div>
    </div>
</body>
</html>
