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

adminComponent('head', [
    'adminPageTitle' => 'Quản lý khuyến mãi — VietPhone Admin',
    'adminActiveNav' => 'coupons',
]);
adminComponent('sidebar');
?>
<main>
    <div class="page-header">
        <div>
            <div class="eyebrow">Quản trị cửa hàng</div>
            <h1>Quản lý khuyến mãi</h1>
            <div class="subtitle">Quản lý mã giảm giá và điều kiện áp dụng cho đơn hàng.</div>
        </div>
        <?php if (!$isStaffUser) : ?>
            <a href="<?= BASE_URL_ADMIN ?>?act=coupon-create" class="btn-add">+ Thêm khuyến mãi</a>
        <?php endif; ?>
    </div>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-label">Tổng khuyến mãi</div>
            <div class="stat-value"><?= count($coupons) ?></div>
        </div>
        <div class="stat-card c-amber">
            <div class="stat-label">Đang hoạt động</div>
            <div class="stat-value"><?= $activeCoupons ?></div>
        </div>
        <div class="stat-card c-blue">
            <div class="stat-label">Còn thể dùng</div>
            <div class="stat-value"><?= $availableCoupons ?></div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-head">
            <h2>Danh sách khuyến mãi</h2>
            <div class="search">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" id="couponSearch" placeholder="Tìm theo mã giảm giá...">
            </div>
        </div>

        <?php if (!empty($coupons)) : ?>
            <div class="table-scroll">
                <table id="couponTable">
                    <thead>
                        <tr>
                            <th>ID</th><th>Mã</th><th>Loại</th><th>Giá trị</th><th>Từ ngày</th><th>Đến ngày</th>
                            <th>Min đơn</th><th>Max giảm</th><th>Số lượng</th><th>Đã dùng</th><th>Trạng thái</th><th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($coupons as $coupon) : ?>
                            <tr>
                                <td class="cell-id">#<?= (int) ($coupon['id'] ?? 0) ?></td>
                                <td class="cell-name coupon-code"><?= e($coupon['code'] ?? '') ?></td>
                                <td><span class="type-badge"><?= e($coupon['type'] ?? '') ?></span></td>
                                <td class="cell-mono"><?= number_format((float) ($coupon['value'] ?? 0), 0, ',', '.') ?></td>
                                <td class="cell-mono"><?= !empty($coupon['start_date']) ? date('d/m/Y', strtotime($coupon['start_date'])) : '—' ?></td>
                                <td class="cell-mono"><?= !empty($coupon['end_date']) ? date('d/m/Y', strtotime($coupon['end_date'])) : (!empty($coupon['expired_at']) ? date('d/m/Y', strtotime($coupon['expired_at'])) : '—') ?></td>
                                <td class="cell-mono"><?= number_format((float) ($coupon['min_order_value'] ?? 0), 0, ',', '.') ?>₫</td>
                                <td class="cell-mono"><?= number_format((float) ($coupon['max_discount'] ?? 0), 0, ',', '.') ?>₫</td>
                                <td class="cell-mono"><?= (int) ($coupon['quantity'] ?? 0) ?></td>
                                <td class="cell-mono"><?= (int) ($coupon['used'] ?? 0) ?></td>
                                <td>
                                    <span class="type-badge <?= ((int) ($coupon['is_active'] ?? 0) === 1) ? 'status-active' : 'status-disabled' ?>">
                                        <?= ((int) ($coupon['is_active'] ?? 0) === 1) ? 'Hoạt động' : 'Tắt' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="<?= BASE_URL_ADMIN ?>?act=coupon-edit&amp;coupon_id=<?= (int) ($coupon['id'] ?? 0) ?>" class="action-link edit">Sửa</a>
                                        <a href="<?= BASE_URL_ADMIN ?>?act=coupon-delete&amp;coupon_id=<?= (int) ($coupon['id'] ?? 0) ?>" class="action-link delete" onclick="return confirm('Xóa khuyến mãi này?')">Xóa</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <div class="empty-state">
                Chưa có khuyến mãi nào được tạo.
                <?php if (!$isStaffUser) : ?>
                    <br><br><a href="<?= BASE_URL_ADMIN ?>?act=coupon-create" class="btn-add">+ Thêm khuyến mãi đầu tiên</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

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
