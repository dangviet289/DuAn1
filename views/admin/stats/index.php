<?php
$statusLabels = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy',
];

adminComponent('head', [
    'adminPageTitle' => 'Thống kê — VietPhone Admin',
    'adminActiveNav' => 'stats',
    'adminExtraCss' => [BASE_URL . 'assets/css/admin-stats.css?v=20260812'],
]);
adminComponent('sidebar');
?>
<main>
    <div class="page-header">
        <div>
            <div class="eyebrow">Quản trị cửa hàng</div>
            <h1>Thống kê tổng quan</h1>
            <div class="subtitle">Theo dõi doanh thu, đơn hàng và hiệu suất bán hàng theo thời gian thực.</div>
        </div>
        <div class="stats-updated">Cập nhật: <?= date('d/m/Y H:i') ?></div>
    </div>

    <div class="stats stats--4">
        <div class="stat-card">
            <div class="stat-label">Tổng doanh thu</div>
            <div class="stat-value stat-value-money"><?= number_format($totalRevenue, 0, ',', '.') ?>₫</div>
        </div>
        <div class="stat-card c-amber">
            <div class="stat-label">Doanh thu tháng này</div>
            <div class="stat-value stat-value-money"><?= number_format($monthRevenue, 0, ',', '.') ?>₫</div>
        </div>
        <div class="stat-card c-blue">
            <div class="stat-label">Tổng đơn hàng</div>
            <div class="stat-value"><?= $totalOrders ?></div>
        </div>
        <div class="stat-card c-teal">
            <div class="stat-label">Đơn hôm nay</div>
            <div class="stat-value"><?= $todayOrders ?></div>
        </div>
    </div>

    <div class="stats stats--4">
        <div class="stat-card">
            <div class="stat-label">Chờ xác nhận</div>
            <div class="stat-value"><?= $pendingOrders ?></div>
        </div>
        <div class="stat-card c-teal">
            <div class="stat-label">Hoàn thành</div>
            <div class="stat-value"><?= $completedOrders ?></div>
        </div>
        <div class="stat-card c-amber">
            <div class="stat-label">Khách hàng</div>
            <div class="stat-value"><?= $totalCustomers ?></div>
        </div>
        <div class="stat-card c-blue">
            <div class="stat-label">Khách mới tháng này</div>
            <div class="stat-value"><?= $newCustomersMonth ?></div>
        </div>
    </div>

    <div class="stats stats--4">
        <div class="stat-card">
            <div class="stat-label">Sản phẩm</div>
            <div class="stat-value"><?= $totalProducts ?></div>
        </div>
        <div class="stat-card c-teal">
            <div class="stat-label">Đang bán</div>
            <div class="stat-value"><?= $activeProducts ?></div>
        </div>
        <div class="stat-card c-amber">
            <div class="stat-label">Sắp hết hàng</div>
            <div class="stat-value"><?= $lowStockProducts ?></div>
        </div>
        <div class="stat-card c-blue">
            <div class="stat-label">Mã giảm giá / Đánh giá</div>
            <div class="stat-value stat-value-sm"><?= $activeCoupons ?> / <?= $totalReviews ?></div>
        </div>
    </div>

    <div class="stats-grid-2">
        <div class="table-card">
            <div class="table-head">
                <h2>Đơn hàng theo trạng thái</h2>
            </div>
            <?php if (!empty($ordersByStatus)) : ?>
                <div class="status-breakdown">
                    <?php foreach ($ordersByStatus as $row) : ?>
                        <?php
                        $statusKey = (string) ($row['status'] ?? '');
                        $count = (int) ($row['total'] ?? 0);
                        $percent = $totalOrders > 0 ? round(($count / $totalOrders) * 100) : 0;
                        ?>
                        <div class="status-row">
                            <div class="status-row-head">
                                <span class="badge <?= adminOrderStatusBadgeClass($statusKey) ?>"><?= e($statusLabels[$statusKey] ?? $statusKey) ?></span>
                                <span class="cell-mono"><?= $count ?> đơn · <?= $percent ?>%</span>
                            </div>
                            <div class="status-bar"><span style="width: <?= $percent ?>%"></span></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="empty-state">Chưa có dữ liệu đơn hàng.</div>
            <?php endif; ?>
        </div>

        <div class="table-card">
            <div class="table-head">
                <h2>Sản phẩm bán chạy</h2>
            </div>
            <?php if (!empty($topProducts)) : ?>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Đã bán</th>
                                <th>Tồn</th>
                                <th>Giá</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topProducts as $product) : ?>
                                <tr>
                                    <td class="cell-name"><?= e($product['name'] ?? '') ?></td>
                                    <td class="cell-mono"><?= (int) ($product['sold'] ?? 0) ?></td>
                                    <td class="cell-mono"><?= (int) ($product['stock'] ?? 0) ?></td>
                                    <td class="cell-total"><?= number_format((float) ($product['price'] ?? 0), 0, ',', '.') ?>₫</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <div class="empty-state">Chưa có dữ liệu sản phẩm.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-card">
        <div class="table-head">
            <h2>Đơn hàng gần đây</h2>
            <a href="<?= BASE_URL_ADMIN ?>?act=order-list" class="btn-back">Xem tất cả</a>
        </div>
        <?php if (!empty($recentOrders)) : ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Khách nhận</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Thời gian</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order) : ?>
                            <?php $orderStatus = (string) ($order['status'] ?? 'pending'); ?>
                            <tr>
                                <td class="cell-id">#<?= (int) ($order['id'] ?? 0) ?></td>
                                <td class="cell-name"><?= e($order['receiver_name'] ?? '—') ?></td>
                                <td class="cell-total"><?= number_format((float) ($order['total_price'] ?? 0), 0, ',', '.') ?>₫</td>
                                <td><span class="badge <?= adminOrderStatusBadgeClass($orderStatus) ?>"><?= e($statusLabels[$orderStatus] ?? $orderStatus) ?></span></td>
                                <td class="cell-mono"><?= e(formatDateTimeVi($order['created_at'] ?? '')) ?></td>
                                <td>
                                    <a class="action-link" href="<?= BASE_URL_ADMIN ?>?act=admin-order-detail&amp;id=<?= (int) ($order['id'] ?? 0) ?>">Chi tiết</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <div class="empty-state">Chưa có đơn hàng nào.</div>
        <?php endif; ?>
    </div>

    <?php if ($cancelledOrders > 0) : ?>
        <div class="stats-note">Có <?= $cancelledOrders ?> đơn đã hủy không được tính vào doanh thu.</div>
    <?php endif; ?>
</main>
</body>
</html>
