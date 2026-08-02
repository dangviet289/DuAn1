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
    <title>Nhân viên · Bảng điều khiển</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: Arial, sans-serif; }
        .panel { max-width: 980px; margin: 40px auto; background: white; border-radius: 16px; padding: 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .badge { background: #f59e0b; color: white; padding: 6px 10px; border-radius: 999px; font-size: 12px; }
        .card { border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; margin-top: 16px; }
        .btn-link { display: inline-block; margin-top: 10px; text-decoration: none; color: #FD8201; font-weight: 600; }
    </style>
</head>
<body>
    <div class="panel">
        <h2>Xin chào, <?= e($_SESSION['username'] ?? 'Nhân viên') ?> <span class="badge">Staff</span></h2>
        <p class="text-muted">Khu vực dành riêng cho nhân viên. Bạn có thể xem thông tin và quản lý một số mục giới hạn.</p>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <h5>📊 Thống kê</h5>
                    <p>Xem tổng quan về đơn hàng, doanh thu, sản phẩm và khách hàng.</p>
                    <a class="btn-link" href="<?= BASE_URL ?>?act=staff-stats">Xem thống kê</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <h5>📦 Đơn hàng</h5>
                    <p>Xem danh sách các đơn hàng, chi tiết và trạng thái.</p>
                    <a class="btn-link" href="<?= BASE_URL ?>?act=staff-orders">Xem đơn hàng</a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <h5>👥 Khách hàng</h5>
                    <p>Danh sách khách hàng, lịch sử mua hàng và thông tin liên hệ.</p>
                    <a class="btn-link" href="<?= BASE_URL ?>?act=staff-customers">Xem khách hàng</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <h5>⭐ Đánh giá</h5>
                    <p>Nhân viên có thể xem danh sách đánh giá sản phẩm từ khách hàng.</p>
                    <a class="btn-link" href="<?= BASE_URL ?>?act=staff-reviews">Xem đánh giá</a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <h5>💻 Quản lý sản phẩm</h5>
                    <p>Nhân viên có thể xem danh sách sản phẩm trong hệ thống.</p>
                    <a class="btn-link" href="<?= BASE_URL_ADMIN ?>?act=product-list">Xem sản phẩm</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <h5>🖼️ Quản lý banner</h5>
                    <p>Nhân viên có thể xem danh sách banner nhưng không được chỉnh sửa.</p>
                    <a class="btn-link" href="<?= BASE_URL_ADMIN ?>banners.php?act=list">Xem banner</a>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="<?= BASE_URL ?>?act=logout" class="btn btn-outline-danger">Đăng xuất</a>
        </div>
    </div>
</body>
</html>
