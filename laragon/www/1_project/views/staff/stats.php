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
    <style>
        body { background: #f8fafc; font-family: Arial, sans-serif; }
        .panel { max-width: 1000px; margin: 40px auto; background: white; border-radius: 16px; padding: 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .stat-card { background: linear-gradient(135deg, #FD8201 0%, #FF5A00 100%); color: white; border-radius: 12px; padding: 24px; margin-bottom: 20px; text-align: center; }
        .stat-card.orders { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stat-card.customers { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stat-card.products { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .stat-value { font-size: 36px; font-weight: bold; }
        .stat-label { font-size: 14px; margin-top: 8px; opacity: 0.9; }
    </style>
</head>
<body>
    <div class="panel">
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
                <div class="stat-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <div class="stat-value"><?= number_format($totalRevenue, 0, ',', '.') ?> đ</div>
                    <div class="stat-label">Doanh thu</div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="<?= BASE_URL ?>?act=logout" class="btn btn-outline-danger">Đăng xuất</a>
        </div>
    </div>
</body>
</html>
