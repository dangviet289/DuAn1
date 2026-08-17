<?php
$orders = $orders ?? [];
$totalRevenue = 0;
foreach ($orders as $order) {
    $totalRevenue += (float) ($order['total_price'] ?? 0);
}
$orderCount = count($orders);

adminComponent('head', [
    'adminPageTitle' => 'Quản lý đơn hàng — VietPhone Admin',
    'adminActiveNav' => 'orders',
]);
adminComponent('sidebar');
?>
<main>
    <div class="eyebrow">Quản trị cửa hàng</div>
    <h1>Quản lý đơn hàng</h1>
    <div class="subtitle">Danh sách đơn hàng và thông tin giao nhận trong hệ thống.</div>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-label">Tổng đơn hàng</div>
            <div class="stat-value"><?= $orderCount ?></div>
        </div>
        <div class="stat-card c-amber">
            <div class="stat-label">Doanh thu</div>
            <div class="stat-value stat-value-money"><?= number_format($totalRevenue, 0, ',', '.') ?>₫</div>
        </div>
        <div class="stat-card c-blue">
            <div class="stat-label">Cập nhật</div>
            <div class="stat-value stat-value-date"><?= date('d/m/Y') ?></div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-head">
            <h2>Danh sách đơn hàng</h2>
            <div class="search">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" id="orderSearch" placeholder="Tìm theo khách hàng...">
            </div>
        </div>

        <div class="filters">
            <button type="button" class="chip active" data-filter="all">Tất cả</button>
            <button type="button" class="chip" data-filter="pending">Đang chờ</button>
            <button type="button" class="chip" data-filter="confirmed">Đã xác nhận</button>
            <button type="button" class="chip" data-filter="unpaid">Chưa thanh toán</button>
        </div>

        <?php if (!empty($orders)) : ?>
            <div class="table-scroll">
                <table id="orderTable">
                    <thead>
                        <tr>
                            <th>ID</th><th>Tạm tính</th><th>Ship</th><th>Giảm</th><th>Tổng</th>
                            <th>Trạng thái</th><th>Thanh toán</th><th>Người nhận</th><th>SĐT</th><th>Địa chỉ</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order) : ?>
                            <?php
                            $status = (string) ($order['status'] ?? 'pending');
                            $paymentStatus = (string) ($order['payment_status'] ?? 'unpaid');
                            $address = (string) ($order['address'] ?? '');
                            ?>
                            <tr data-status="<?= e($status) ?>" data-payment="<?= e($paymentStatus) ?>" data-receiver="<?= e(strtolower($order['receiver_name'] ?? '')) ?>">
                                <td class="cell-id">#<?= (int) ($order['id'] ?? 0) ?></td>
                                <td class="cell-mono"><?= number_format((float) ($order['sub_total'] ?? 0), 0, ',', '.') ?>đ</td>
                                <td class="cell-mono"><?= number_format((float) ($order['shipping_fee'] ?? 0), 0, ',', '.') ?>đ</td>
                                <td class="cell-mono"><?= number_format((float) ($order['discount'] ?? 0), 0, ',', '.') ?>đ</td>
                                <td class="cell-total"><?= number_format((float) ($order['total_price'] ?? 0), 0, ',', '.') ?>đ</td>
                                <td><span class="badge <?= adminOrderStatusBadgeClass($status) ?>"><?= e($status) ?></span></td>
                                <td><span class="badge <?= adminPaymentBadgeClass($paymentStatus) ?>"><?= e($paymentStatus) ?></span></td>
                                <td class="cell-name"><?= e($order['receiver_name'] ?? '') ?></td>
                                <td class="cell-mono"><?= e($order['phone'] ?? '') ?></td>
                                <td class="cell-addr" title="<?= e($address) ?>"><?= e($address) ?></td>
                                <td>
                                    <div class="row-actions">
                                        <a class="icon-btn" href="<?= BASE_URL_ADMIN ?>?act=admin-order-detail&amp;id=<?= (int) ($order['id'] ?? 0) ?>" title="Xem chi tiết">
                                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="table-foot">
                <span id="visibleCount">Hiển thị <?= $orderCount ?> / <?= $orderCount ?> đơn hàng</span>
                <span>Trang 1 / 1</span>
            </div>
        <?php else : ?>
            <div class="empty-state">Chưa có đơn hàng nào trong hệ thống.</div>
        <?php endif; ?>
    </div>
</main>

<script>
(function () {
    const searchInput = document.getElementById('orderSearch');
    const chips = document.querySelectorAll('.chip[data-filter]');
    const rows = document.querySelectorAll('#orderTable tbody tr');
    const visibleCount = document.getElementById('visibleCount');
    const total = rows.length;
    let activeFilter = 'all';

    function rowMatchesFilter(row) {
        const status = row.dataset.status || '';
        const payment = row.dataset.payment || '';
        if (activeFilter === 'pending') return status === 'pending';
        if (activeFilter === 'confirmed') return ['confirmed', 'shipping', 'delivered', 'completed'].includes(status);
        if (activeFilter === 'unpaid') return payment === 'unpaid';
        return true;
    }

    function applyFilters() {
        const term = (searchInput?.value || '').trim().toLowerCase();
        let shown = 0;
        rows.forEach(function (row) {
            const visible = (!term || (row.dataset.receiver || '').includes(term)) && rowMatchesFilter(row);
            row.style.display = visible ? '' : 'none';
            if (visible) shown++;
        });
        if (visibleCount) visibleCount.textContent = 'Hiển thị ' + shown + ' / ' + total + ' đơn hàng';
    }

    searchInput?.addEventListener('input', applyFilters);
    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            chips.forEach(function (item) { item.classList.remove('active'); });
            chip.classList.add('active');
            activeFilter = chip.dataset.filter || 'all';
            applyFilters();
        });
    });
})();
</script>
</body>
</html>
