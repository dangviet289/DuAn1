<?php
$isStaffUser = isStaff();
$orders = $orders ?? [];
$totalRevenue = 0;
foreach ($orders as $order) {
    $totalRevenue += (float) ($order['total_price'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Quản lý đơn hàng</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin-orders-list.css?v=20260806">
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
                <a href="<?= BASE_URL_ADMIN ?>?act=order-list" class="active">📦 Đơn hàng</a>
                <a href="<?= BASE_URL_ADMIN ?>?act=user-list">👤 Khách hàng</a>
                <a href="<?= BASE_URL_ADMIN ?>?act=coupon-list">🏷️ Khuyến mãi</a>
            </nav>
            <div class="back-home">
                <a href="<?= BASE_URL ?>">← Về trang chủ</a>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <div>
                    <div class="eyebrow">Quản trị cửa hàng</div>
                    <h1>Quản lý đơn hàng</h1>
                    <p>Danh sách đơn hàng và thông tin giao nhận trong hệ thống.</p>
                </div>
            </div>

            <div class="stat-row">
                <div class="stat-crate green-accent">
                    <div class="stat-label">Tổng đơn hàng</div>
                    <div class="stat-value"><?= count($orders) ?></div>
                </div>
                <div class="stat-crate papaya-accent">
                    <div class="stat-label">Doanh thu</div>
                    <div class="stat-value stat-value-money"><?= number_format($totalRevenue, 0, ',', '.') ?>₫</div>
                </div>
                <div class="stat-crate">
                    <div class="stat-label">Cập nhật</div>
                    <div class="stat-value stat-value-date"><?= date('d/m/Y') ?></div>
                </div>
            </div>

            <div class="card-panel">
                <div class="card-panel-head">
                    <h2>Danh sách đơn hàng</h2>
                    <div class="search-box">
                        <span class="icon">🔍</span>
                        <input type="text" id="orderSearch" placeholder="Tìm theo khách hàng...">
                    </div>
                </div>

                <?php if (!empty($orders)) : ?>
                    <div class="table-responsive">
                        <table class="product-table" id="orderTable">
                            <thead>
                                <tr>
                                    <th>ID</th><th>User ID</th><th>Tạm tính</th><th>Ship</th><th>Giảm</th><th>Tổng</th><th>Trạng thái</th><th>Thanh toán</th><th>Người nhận</th><th>SĐT</th><th>Địa chỉ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order) : ?>
                                    <tr>
                                        <td class="product-id">#<?= (int) ($order['id'] ?? 0) ?></td>
                                        <td><?= (int) ($order['user_id'] ?? 0) ?></td>
                                        <td><?= number_format((float) ($order['sub_total'] ?? 0), 0, ',', '.') ?>₫</td>
                                        <td><?= number_format((float) ($order['shipping_fee'] ?? 0), 0, ',', '.') ?>₫</td>
                                        <td><?= number_format((float) ($order['discount'] ?? 0), 0, ',', '.') ?>₫</td>
                                        <td class="product-price"><?= number_format((float) ($order['total_price'] ?? 0), 0, ',', '.') ?>₫</td>
                                        <td><span class="type-badge"><?= htmlspecialchars($order['status'] ?? '') ?></span></td>
                                        <td><?= htmlspecialchars($order['payment_status'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($order['receiver_name'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($order['phone'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($order['address'] ?? '') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else : ?>
                    <div class="empty-state">
                        <div class="stamp">📦</div>
                        <p>Chưa có đơn hàng nào trong hệ thống.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        const orderSearch = document.getElementById('orderSearch');
        if (orderSearch) {
            orderSearch.addEventListener('input', function () {
                const term = this.value.trim().toLowerCase();
                document.querySelectorAll('#orderTable tbody tr').forEach(function (row) {
                    const receiver = row.children[8].textContent.toLowerCase();
                    row.style.display = receiver.includes(term) ? '' : 'none';
                });
            });
        }
    </script>
</body>
</html>
