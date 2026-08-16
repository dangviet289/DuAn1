<?php
$couponId = (int) ($coupon['id'] ?? 0);
$couponType = (string) ($coupon['type'] ?? 'percent');
$couponValue = (float) ($coupon['value'] ?? 0);
$couponCode = (string) ($coupon['code'] ?? '');

$adminPageTitle = 'Sửa khuyến mãi — VietPhone Admin';
$adminActiveNav = 'coupons';
$adminUseBootstrap = true;
$adminFormPage = true;
adminComponent('head', compact('adminPageTitle', 'adminActiveNav', 'adminUseBootstrap', 'adminFormPage'));
adminComponent('sidebar');
?>
<main>
    <div class="page-header">
        <div>
            <div class="edit-badge">Chỉnh sửa · #<?= $couponId ?></div>
            <div class="eyebrow">Quản trị khuyến mãi</div>
            <h1>Sửa khuyến mãi</h1>
            <div class="subtitle">Cập nhật thông tin mã giảm giá hiện có.</div>
        </div>
        <a href="<?= BASE_URL_ADMIN ?>?act=coupon-list" class="btn-back">← Danh sách khuyến mãi</a>
    </div>

    <form method="POST" action="<?= BASE_URL_ADMIN ?>?act=coupon-update" id="couponForm">
        <input type="hidden" name="coupon_id" value="<?= $couponId ?>">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <div class="admin-edit-grid">
            <div>
                <section class="form-section">
                    <div class="form-section__head">
                        <div>
                            <h2>Mã giảm giá</h2>
                            <p>Code và loại giảm giá áp dụng cho đơn hàng.</p>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="code">Mã code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="code" name="code" value="<?= e($couponCode) ?>" required placeholder="SUMMER2026">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="type">Loại giảm</label>
                            <select class="form-select" id="type" name="type">
                                <option value="percent" <?= $couponType === 'percent' ? 'selected' : '' ?>>Phần trăm (%)</option>
                                <option value="fixed" <?= $couponType === 'fixed' ? 'selected' : '' ?>>Số tiền cố định</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="value">Giá trị giảm <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="value" name="value" min="0" step="0.01" value="<?= e($couponValue) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Trạng thái</label>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?= ((int) ($coupon['is_active'] ?? 0) === 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active">Đang kích hoạt</label>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <div class="form-section__head">
                        <div>
                            <h2>Thời hạn &amp; điều kiện</h2>
                            <p>Giới hạn thời gian và giá trị đơn tối thiểu.</p>
                        </div>
                    </div>
                    <div class="form-grid-2">
                        <div>
                            <label class="form-label" for="start_date">Từ ngày</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="<?= !empty($coupon['start_date']) ? date('Y-m-d', strtotime($coupon['start_date'])) : '' ?>">
                        </div>
                        <div>
                            <label class="form-label" for="end_date">Đến ngày</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="<?= !empty($coupon['end_date']) ? date('Y-m-d', strtotime($coupon['end_date'])) : (!empty($coupon['expired_at']) ? date('Y-m-d', strtotime($coupon['expired_at'])) : '') ?>">
                        </div>
                        <div>
                            <label class="form-label" for="min_order_value">Đơn tối thiểu</label>
                            <input type="number" class="form-control" id="min_order_value" name="min_order_value" min="0" step="0.01" value="<?= e($coupon['min_order_value'] ?? 0) ?>">
                        </div>
                        <div>
                            <label class="form-label" for="max_discount">Giảm tối đa</label>
                            <input type="number" class="form-control" id="max_discount" name="max_discount" min="0" step="0.01" value="<?= e($coupon['max_discount'] ?? 0) ?>">
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <div class="form-section__head">
                        <div>
                            <h2>Số lượng sử dụng</h2>
                            <p>Giới hạn lượt dùng và số lần đã sử dụng.</p>
                        </div>
                    </div>
                    <div class="form-grid-2">
                        <div>
                            <label class="form-label" for="quantity">Số lượng</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="0" step="1" value="<?= e($coupon['quantity'] ?? 0) ?>">
                        </div>
                        <div>
                            <label class="form-label" for="used">Đã dùng</label>
                            <input type="number" class="form-control" id="used" name="used" min="0" step="1" value="<?= e($coupon['used'] ?? 0) ?>">
                        </div>
                    </div>
                </section>

                <div class="form-actions-sticky">
                    <span class="hint">Kiểm tra ngày hết hạn trước khi lưu.</span>
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-primary px-4">Lưu thay đổi</button>
                        <a href="<?= BASE_URL_ADMIN ?>?act=coupon-list" class="btn btn-secondary">Hủy</a>
                    </div>
                </div>
            </div>

            <aside class="form-sticky-aside">
                <div class="preview-card">
                    <h3>Xem trước</h3>
                    <div class="coupon-preview-card">
                        <strong id="previewCode"><?= e($couponCode !== '' ? $couponCode : 'MÃ GIẢM GIÁ') ?></strong>
                        <span id="previewValue">
                            <?php if ($couponType === 'percent') : ?>
                                Giảm <?= e(rtrim(rtrim(number_format($couponValue, 2, '.', ''), '0'), '.')) ?>%
                            <?php else : ?>
                                Giảm <?= number_format($couponValue, 0, ',', '.') ?>đ
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="preview-meta mt-3">
                        <div><span>Trạng thái</span><strong id="previewStatus"><?= ((int) ($coupon['is_active'] ?? 0) === 1) ? 'Đang bật' : 'Tắt' ?></strong></div>
                        <div><span>Đã dùng</span><strong><?= (int) ($coupon['used'] ?? 0) ?> / <?= (int) ($coupon['quantity'] ?? 0) ?></strong></div>
                    </div>
                </div>
            </aside>
        </div>
    </form>
</main>

<script>
(function () {
    const codeInput = document.getElementById('code');
    const typeInput = document.getElementById('type');
    const valueInput = document.getElementById('value');
    const activeInput = document.getElementById('is_active');
    const previewCode = document.getElementById('previewCode');
    const previewValue = document.getElementById('previewValue');
    const previewStatus = document.getElementById('previewStatus');

    function formatValue() {
        const value = parseFloat(valueInput.value || '0') || 0;
        if (typeInput.value === 'percent') {
            previewValue.textContent = 'Giảm ' + value + '%';
        } else {
            previewValue.textContent = 'Giảm ' + value.toLocaleString('vi-VN') + 'đ';
        }
    }

    codeInput.addEventListener('input', function () {
        previewCode.textContent = this.value.trim() || 'MÃ GIẢM GIÁ';
    });
    typeInput.addEventListener('change', formatValue);
    valueInput.addEventListener('input', formatValue);
    activeInput.addEventListener('change', function () {
        previewStatus.textContent = this.checked ? 'Đang bật' : 'Tắt';
    });
})();
</script>
</body>
</html>
