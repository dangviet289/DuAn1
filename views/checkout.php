<?php
$pageTitle = 'Thanh toán - VietPhone';
$pageCss = ['checkout.css'];
$checkoutStep = 2;
storefrontComponent('storefront-head', compact('pageTitle', 'pageCss'));
include PATH_ROOT . 'views/components/header.php';
?>

<?php
// Defensive defaults for checkout view
$checkoutError = $checkoutError ?? '';
$checkoutSuccess = $checkoutSuccess ?? '';
$addresses = $addresses ?? [];
$defaultAddress = $defaultAddress ?? [];
$standardShippingFee = isset($standardShippingFee) ? $standardShippingFee : 0;
$expressShippingFee = isset($expressShippingFee) ? $expressShippingFee : 0;
$subTotal = $subTotal ?? 0;
$discount = $discount ?? 0;
$appliedCoupon = $appliedCoupon ?? null;
$cartItems = $cartItems ?? [];
$shippingFee = $shippingFee ?? 0;
$total = $total ?? ($subTotal - $discount + $shippingFee);
?>

<main class="checkout-shell storefront-page">
    <nav class="page-breadcrumb"><a href="<?= BASE_URL ?>">Trang chủ</a><span>/</span><a href="<?= BASE_URL ?>?act=cart">Giỏ hàng</a><span>/</span><span>Thanh toán</span></nav>
    <?php storefrontComponent('checkout-steps', compact('checkoutStep')); ?>
    <div class="checkout-heading"><div><span class="eyebrow">Bước cuối</span><h1>Thông tin giao hàng</h1></div><a href="<?= BASE_URL ?>?act=cart">← Quay lại giỏ hàng</a></div>

    <?php if ($checkoutError) : storefrontComponent('storefront-alert', ['alertType' => 'error', 'alertMessage' => $checkoutError]); endif; ?>
    <?php if ($checkoutSuccess) : storefrontComponent('storefront-alert', ['alertType' => 'success', 'alertMessage' => $checkoutSuccess]); endif; ?>

    <form method="post" action="<?= BASE_URL ?>?act=checkout-place-order" id="checkoutForm" class="checkout-layout">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="checkout-main">
            <?php if ($addresses) : ?>
                <section class="checkout-card">
                    <div class="section-head"><span class="step-number">1</span><div><h2>Địa chỉ đã lưu</h2><p>Chọn nhanh một địa chỉ hoặc nhập địa chỉ khác bên dưới.</p></div></div>
                    <div class="saved-addresses">
                        <?php foreach ($addresses as $addressItem) : ?>
                            <button
                                type="button"
                                class="saved-address <?= !empty($addressItem['is_default']) ? 'is-selected' : '' ?>"
                                data-address='<?= e(json_encode($addressItem, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>'
                            >
                                <span><strong><?= e($addressItem['receiver_name']) ?></strong><?php if (!empty($addressItem['is_default'])) : ?><em>Mặc định</em><?php endif; ?></span>
                                <small><?= e($addressItem['phone']) ?></small>
                                <small><?= e(implode(', ', array_filter([$addressItem['address'], $addressItem['ward'], $addressItem['district'], $addressItem['city']]))) ?></small>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <section class="checkout-card">
                <div class="section-head"><span class="step-number"><?= $addresses ? '2' : '1' ?></span><div><h2>Người nhận hàng</h2><p>Thông tin này chỉ dùng để giao và liên hệ về đơn hàng.</p></div></div>
                <div class="form-grid">
                    <label><span>Họ và tên người nhận *</span><input id="receiverName" name="receiver_name" value="<?= e($defaultAddress['receiver_name'] ?? $_SESSION['username'] ?? '') ?>" required autocomplete="name"></label>
                    <label><span>Số điện thoại *</span><input id="receiverPhone" type="tel" name="phone" value="<?= e($defaultAddress['phone'] ?? '') ?>" required inputmode="numeric" autocomplete="tel"></label>
                    <label class="full"><span>Số nhà, tên đường *</span><input id="addressLine" name="address" value="<?= e($defaultAddress['address'] ?? '') ?>" required autocomplete="address-line1"></label>
                    <label><span>Phường / Xã *</span><input id="addressWard" name="ward" value="<?= e($defaultAddress['ward'] ?? '') ?>" required autocomplete="address-line2"></label>
                    <label><span>Quận / Huyện *</span><input id="addressDistrict" name="district" value="<?= e($defaultAddress['district'] ?? '') ?>" required></label>
                    <label class="full"><span>Tỉnh / Thành phố *</span><input id="addressCity" name="city" value="<?= e($defaultAddress['city'] ?? '') ?>" required autocomplete="address-level1"></label>
                    <fieldset class="full address-type"><legend>Loại địa chỉ</legend><label><input type="radio" name="address_type" value="home" checked><span>Nhà riêng</span></label><label><input type="radio" name="address_type" value="work"><span>Công ty</span></label><label><input type="radio" name="address_type" value="other"><span>Khác</span></label></fieldset>
                    <label class="check-label full"><input type="checkbox" name="save_address" value="1"><span>Lưu địa chỉ này vào tài khoản</span></label>
                    <label class="check-label full nested-check"><input type="checkbox" name="set_default_address" value="1"><span>Đặt làm địa chỉ mặc định</span></label>
                    <label class="full"><span>Ghi chú giao hàng (không bắt buộc)</span><textarea name="note" maxlength="1000" placeholder="Ví dụ: gọi trước khi giao, giao giờ hành chính..."></textarea></label>
                </div>
            </section>

            <section class="checkout-card">
                <div class="section-head"><span class="step-number"><?= $addresses ? '3' : '2' ?></span><div><h2>Giao hàng & thanh toán</h2><p>Chọn phương án phù hợp với bạn.</p></div></div>
                <div class="choice-list">
                    <label class="choice-card"><input type="radio" name="shipping_method" value="standard" data-fee="<?= (float) $standardShippingFee ?>" checked><span><strong>Giao hàng tiêu chuẩn</strong><small>Nhận hàng trong 2–4 ngày · <?= $standardShippingFee > 0 ? formatVnd($standardShippingFee) : 'Miễn phí' ?></small></span></label>
                    <label class="choice-card"><input type="radio" name="shipping_method" value="express" data-fee="<?= (float) $expressShippingFee ?>"><span><strong>Giao hàng nhanh</strong><small>Nhận hàng trong 1–2 ngày · <?= formatVnd($expressShippingFee) ?></small></span></label>
                </div>
                <div class="choice-list payment-list">
                    <label class="choice-card"><input type="radio" name="payment_method" value="cod" checked><span><strong>Thanh toán khi nhận hàng (COD)</strong><small>Thanh toán cho nhân viên giao hàng.</small></span></label>
                    <label class="choice-card"><input type="radio" name="payment_method" value="bank_transfer"><span><strong>Chuyển khoản ngân hàng</strong><small>Quét mã VietQR thanh toán nhanh &amp; tự động.</small></span></label>
                </div>

                <!-- BANK QR CODE BOX -->
                <div class="bank-qr-box" id="bankQrBox" style="display: none;">
                    <div class="qr-header">
                        <div class="qr-bank-logo">VCB</div>
                        <div>
                            <strong>Thanh toán qua VietQR / Ngân hàng</strong>
                            <p>Quét mã QR bằng app ngân hàng hoặc MoMo để thanh toán chính xác</p>
                        </div>
                    </div>

                    <div class="qr-body">
                        <div class="qr-img-card">
                            <img id="vietQrImg" src="" alt="Mã QR VietQR">
                            <div class="qr-scan-hint">📲 Mở app ngân hàng quét mã QR này</div>
                        </div>

                        <div class="qr-info-grid">
                            <div class="qr-info-row">
                                <span class="qr-label">Ngân hàng</span>
                                <strong class="qr-value">Vietcombank (VCB)</strong>
                            </div>
                            <div class="qr-info-row">
                                <span class="qr-label">Số tài khoản</span>
                                <div class="qr-value-group">
                                    <strong class="qr-value">0123456789</strong>
                                    <button type="button" class="btn-copy" onclick="copyToClipboard('0123456789', this)">Sao chép</button>
                                </div>
                            </div>
                            <div class="qr-info-row">
                                <span class="qr-label">Chủ tài khoản</span>
                                <strong class="qr-value">VIETPHONE</strong>
                            </div>
                            <div class="qr-info-row">
                                <span class="qr-label">Số tiền</span>
                                <div class="qr-value-group">
                                    <strong class="qr-value text-price" id="qrAmountDisplay"><?= formatVnd($total) ?></strong>
                                    <button type="button" class="btn-copy" id="btnCopyAmount">Sao chép</button>
                                </div>
                            </div>
                            <div class="qr-info-row">
                                <span class="qr-label">Nội dung CK</span>
                                <div class="qr-value-group">
                                    <strong class="qr-value text-memo" id="qrMemoDisplay">VP<?= (int) ($_SESSION['user_id'] ?? 0) ?></strong>
                                    <button type="button" class="btn-copy" id="btnCopyMemo">Sao chép</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <aside class="checkout-summary" data-subtotal="<?= (float) $subTotal ?>" data-discount="<?= (float) $discount ?>">
            <h2>Đơn hàng của bạn</h2>
            <div class="summary-products">
                <?php foreach ($cartItems as $item) : ?>
                    <div class="summary-product">
                        <img src="<?= e(normalizeProductImageUrl($item['thumbnail'])) ?>" alt="">
                        <div><strong><?= e($item['name']) ?></strong><span><?= e(implode(' · ', array_filter([$item['color'], $item['storage']]))) ?> · x<?= (int) $item['quantity'] ?></span></div>
                        <b><?= formatVnd($item['price'] * $item['quantity']) ?></b>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="summary-row"><span>Tạm tính</span><strong><?= formatVnd($subTotal) ?></strong></div>
            <div class="summary-row"><span>Phí vận chuyển</span><strong id="shippingFeeText"><?= $shippingFee > 0 ? formatVnd($shippingFee) : 'Miễn phí' ?></strong></div>
            <?php if ($discount > 0) : ?><div class="summary-row discount"><span>Giảm giá<?= $appliedCoupon ? ' (' . e($appliedCoupon['code']) . ')' : '' ?></span><strong>−<?= formatVnd($discount) ?></strong></div><?php endif; ?>
            <div class="summary-total"><span>Tổng thanh toán</span><strong id="checkoutTotal"><?= formatVnd($total) ?></strong></div>
            <button class="place-order-button" id="placeOrderSidebarBtn" type="submit">Đặt hàng</button>
            <p class="order-agreement">Bằng việc đặt hàng, bạn đồng ý với điều khoản mua hàng và chính sách bảo mật của VietPhone.</p>
            <div class="secure-note">🔒 Thông tin của bạn được bảo mật</div>
        </aside>
    </form>
</main>

<?php include PATH_ROOT . 'views/components/footer.php'; ?>
<script>
const summary = document.querySelector('.checkout-summary');
const formatter = new Intl.NumberFormat('vi-VN');
const currentUserId = <?= (int) ($_SESSION['user_id'] ?? 0) ?>;

function getNumericTotal() {
    const selectedShipping = document.querySelector('input[name="shipping_method"]:checked');
    const fee = Number(selectedShipping?.dataset.fee || 0);
    return Math.max(0, Number(summary.dataset.subtotal || 0) - Number(summary.dataset.discount || 0) + fee);
}

function updateQrCodeInfo() {
    const total = getNumericTotal();
    const phoneInput = document.getElementById('receiverPhone')?.value.trim().replace(/\D/g, '') || '';
    const memoText = 'VP' + currentUserId + (phoneInput ? ' ' + phoneInput : '');

    document.getElementById('qrAmountDisplay').textContent = formatter.format(total) + 'đ';
    document.getElementById('qrMemoDisplay').textContent = memoText;

    const qrUrl = 'https://img.vietqr.io/image/VCB-0123456789-compact2.png?amount=' + total + '&addInfo=' + encodeURIComponent(memoText) + '&accountName=VIETPHONE';
    const qrImg = document.getElementById('vietQrImg');
    if (qrImg) qrImg.src = qrUrl;
}

function copyToClipboard(text, btnElement) {
    navigator.clipboard.writeText(text).then(() => {
        const originalText = btnElement.textContent;
        btnElement.textContent = '✓ Đã chép';
        btnElement.classList.add('copied');
        setTimeout(() => {
            btnElement.textContent = originalText;
            btnElement.classList.remove('copied');
        }, 2000);
    }).catch(err => {
        console.error('Không thể sao chép: ', err);
    });
}

document.querySelectorAll('input[name="shipping_method"]').forEach(function (input) {
    input.addEventListener('change', function () {
        const total = getNumericTotal();
        const fee = Number(input.dataset.fee || 0);
        document.getElementById('shippingFeeText').textContent = fee > 0 ? formatter.format(fee) + 'đ' : 'Miễn phí';
        document.getElementById('checkoutTotal').textContent = formatter.format(total) + 'đ';
        updateQrCodeInfo();
    });
});

const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
const bankQrBox = document.getElementById('bankQrBox');
const sidebarBtn = document.getElementById('placeOrderSidebarBtn');

function togglePaymentMethodView() {
    const selectedMethod = document.querySelector('input[name="payment_method"]:checked')?.value;
    if (selectedMethod === 'bank_transfer') {
        bankQrBox.style.display = 'block';
        if (sidebarBtn) sidebarBtn.textContent = '✓ Xác nhận đã chuyển khoản & Đặt hàng';
        updateQrCodeInfo();
    } else {
        bankQrBox.style.display = 'none';
        if (sidebarBtn) sidebarBtn.textContent = 'Đặt hàng';
    }
}

paymentRadios.forEach(radio => radio.addEventListener('change', togglePaymentMethodView));
document.getElementById('receiverPhone')?.addEventListener('input', updateQrCodeInfo);
togglePaymentMethodView();

document.getElementById('btnCopyAmount')?.addEventListener('click', function() {
    const total = getNumericTotal();
    copyToClipboard(total.toString(), this);
});

document.getElementById('btnCopyMemo')?.addEventListener('click', function() {
    const memoText = document.getElementById('qrMemoDisplay').textContent;
    copyToClipboard(memoText, this);
});

document.querySelectorAll('[data-address]').forEach(function (button) {
    button.addEventListener('click', function () {
        document.querySelectorAll('[data-address]').forEach(function (item) { item.classList.remove('is-selected'); });
        button.classList.add('is-selected');
        const value = JSON.parse(button.dataset.address);
        document.getElementById('receiverName').value = value.receiver_name || '';
        document.getElementById('receiverPhone').value = value.phone || '';
        document.getElementById('addressLine').value = value.address || '';
        document.getElementById('addressWard').value = value.ward || '';
        document.getElementById('addressDistrict').value = value.district || '';
        document.getElementById('addressCity').value = value.city || '';
        updateQrCodeInfo();
    });
});

const saveAddress = document.querySelector('input[name="save_address"]');
const defaultAddress = document.querySelector('input[name="set_default_address"]');
function syncAddressOptions() { defaultAddress.disabled = !saveAddress.checked; if (!saveAddress.checked) defaultAddress.checked = false; }
saveAddress.addEventListener('change', syncAddressOptions); syncAddressOptions();
</script>
</body>
</html>
