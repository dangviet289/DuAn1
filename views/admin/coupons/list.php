<?php
$isStaffUser = isStaff();
$coupons = $coupons ?? [];
$activeCoupons = 0;
$availableCoupons = 0;
foreach ($coupons as $coupon) {
    if ((int) ($coupon['is_active'] ?? 0) === 1) {
        $activeCoupons++;
    }
    if ((int) ($coupon['quantity'] ?? 0) > (int) ($coupon['used'] ?? 0)) {
        $availableCoupons++;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Quản lý khuyến mãi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin-coupons-list.css?v=20260806">
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-word">VietPhone</span>
            </div>
            <nav>
                <a href="<?= BASE_URL_ADMIN ?>?act=product-list">🧺 Sản phẩm</a>
                <a href="<?= BASE_URL_ADMIN ?>banners.php?act=list">🖼️ Banner</a>
                <a href="<?= BASE_URL_ADMIN ?>?act=order-list">📦 Đơn hàng</a>
                <a href="<?= BASE_URL_ADMIN ?>?act=user-list">👤 Khách hàng</a>
                <a href="<?= BASE_URL_ADMIN ?>?act=coupon-list" class="active">🏷️ Khuyến mãi</a>
            </nav>
            <div class="back-home">
                <a href="<?= BASE_URL ?>">← Về trang chủ</a>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <div>
                    <div class="eyebrow">Quản trị cửa hàng</div>
                    <h1>Quản lý khuyến mãi</h1>
                    <p>Quản lý mã giảm giá và điều kiện áp dụng cho đơn hàng.</p>
                </div>
                <?php if (!$isStaffUser) : ?>
                    <a href="<?= BASE_URL_ADMIN ?>?act=coupon-create" class="btn-add">+ Thêm khuyến mãi</a>
                <?php endif; ?>
            </div>

            <div class="stat-row">
                <div class="stat-crate green-accent">
                    <div class="stat-label">Tổng khuyến mãi</div>
                    <div class="stat-value"><?= count($coupons) ?></div>
                </div>
                <div class="stat-crate papaya-accent">
                    <div class="stat-label">Đang hoạt động</div>
                    <div class="stat-value"><?= $activeCoupons ?></div>
                </div>
                <div class="stat-crate">
                    <div class="stat-label">Còn thể dùng</div>
                    <div class="stat-value"><?= $availableCoupons ?></div>
                </div>
            </div>

            <div class="card-panel">
                <div class="card-panel-head">
                    <h2>Danh sách khuyến mãi</h2>
                    <div class="search-box">
                        <span class="icon">🔍</span>
                        <input type="text" id="couponSearch" placeholder="Tìm theo mã giảm giá...">
                    </div>
                </div>

                <?php if (!empty($coupons)) : ?>
                    <div class="table-responsive">
                        <table class="product-table" id="couponTable">
                            <thead>
                                <tr>
                                    <th>ID</th><th>Mã</th><th>Loại</th><th>Giá trị</th><th>Từ ngày</th><th>Đến ngày</th><th>Min đơn</th><th>Max giảm</th><th>Số lượng</th><th>Đã dùng</th><th>Trạng thái</th><th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($coupons as $coupon) : ?>
                                    <tr>
                                        <td class="product-id">#<?= (int) ($coupon['id'] ?? 0) ?></td>
                                        <td class="product-name coupon-code"><?= htmlspecialchars($coupon['code'] ?? '') ?></td>
                                        <td><span class="type-badge"><?= htmlspecialchars($coupon['type'] ?? '') ?></span></td>
                                        <td class="product-price"><?= number_format((float) ($coupon['value'] ?? 0), 0, ',', '.') ?></td>
                                        <td><?= !empty($coupon['start_date']) ? date('d/m/Y', strtotime($coupon['start_date'])) : '—' ?></td>
                                        <td><?= !empty($coupon['end_date']) ? date('d/m/Y', strtotime($coupon['end_date'])) : (!empty($coupon['expired_at']) ? date('d/m/Y', strtotime($coupon['expired_at'])) : '—') ?></td>
                                        <td><?= number_format((float) ($coupon['min_order_value'] ?? 0), 0, ',', '.') ?>₫</td>
                                        <td><?= number_format((float) ($coupon['max_discount'] ?? 0), 0, ',', '.') ?>₫</td>
                                        <td><?= (int) ($coupon['quantity'] ?? 0) ?></td>
                                        <td><?= (int) ($coupon['used'] ?? 0) ?></td>
                                        <td><span class="type-badge <?= ((int) ($coupon['is_active'] ?? 0) === 1) ? 'status-active' : 'status-disabled' ?>"><?= ((int) ($coupon['is_active'] ?? 0) === 1) ? 'Hoạt động' : 'Tắt' ?></span></td>
                                        <td>
                                            <div class="row-actions">
                                                <a href="<?= BASE_URL_ADMIN ?>?act=coupon-edit&coupon_id=<?= (int) ($coupon['id'] ?? 0) ?>" class="action-edit">✏️ Sửa</a>
                                                <a href="<?= BASE_URL_ADMIN ?>?act=coupon-delete&coupon_id=<?= (int) ($coupon['id'] ?? 0) ?>" class="action-delete" onclick="return confirm('Xóa khuyến mãi này?')">🗑️ Xóa</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else : ?>
                    <div class="empty-state">
                        <div class="stamp">🏷️</div>
                        <p>Chưa có khuyến mãi nào được tạo.</p>
                        <?php if (!$isStaffUser) : ?>
                            <a href="<?= BASE_URL_ADMIN ?>?act=coupon-create" class="btn-add">+ Thêm khuyến mãi đầu tiên</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        const couponSearch = document.getElementById('couponSearch');
        if (couponSearch) {
            couponSearch.addEventListener('input', function () {
                const term = this.value.trim().toLowerCase();
                document.querySelectorAll('#couponTable tbody tr').forEach(function (row) {
                    const code = row.querySelector('.coupon-code').textContent.toLowerCase();
                    row.style.display = code.includes(term) ? '' : 'none';
                });
            });
        }
    </script>
</body>
</html>
