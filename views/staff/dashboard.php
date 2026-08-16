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
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/staff-dashboard.css?v=20260806">
</head>
<body>
    <div class="panel">
        <?php require __DIR__ . '/_flash.php'; ?>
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
                    <p>Xem danh sách các đơn hàng, chi tiết và xác nhận đơn hàng mới.</p>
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
            <form method="post" action="<?= BASE_URL ?>?act=logout" class="d-inline">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button type="submit" class="btn btn-outline-danger">Đăng xuất</button>
            </form>
        </div>
    </div>
</body>
</html>
