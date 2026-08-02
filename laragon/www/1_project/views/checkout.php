<?php
$appliedCoupon = $appliedCoupon ?? ($_SESSION['applied_coupon'] ?? null);
$discount = $discount ?? 0;
$deliveryOptions = [
    'standard' => ['label' => 'Giao hàng tiết kiệm', 'fee' => 30000, 'desc' => '2-4 ngày', 'icon' => '🚚'],
    'fast' => ['label' => 'Hỏa tốc 24h', 'fee' => 49000, 'desc' => '24h', 'icon' => '⚡'],
];
$selectedShipping = $_POST['shipping_method'] ?? 'standard';
$shippingFee = $deliveryOptions[$selectedShipping]['fee'] ?? 30000;
$checkoutError = $_SESSION['checkout_error'] ?? null;
$checkoutSuccess = $_SESSION['checkout_success'] ?? null;
unset($_SESSION['checkout_error'], $_SESSION['checkout_success']);

$userName = $userName ?? ($_SESSION['username'] ?? '');
$userPhone = $userPhone ?? ($_SESSION['phone'] ?? '');
$userAddress = $userAddress ?? ($_SESSION['address'] ?? '');

$cartItems = $cartItems ?? [];
$subTotal = 0;
foreach ($cartItems as $item) {
    $subTotal += (float) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 1);
}
$total = $subTotal + $shippingFee - $discount;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán - VietPhone</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #FD8201; --primary-soft: #FFF5EC; --ink: #222; --muted: #7a7d85; --line: #e5e7eb; --paper: #fff; --bg: #f5f5f5; --success: #1f9d4f; }
        * { box-sizing: border-box; }
        body { margin: 0; background: linear-gradient(180deg, #FFF5EC 0%, #f5f5f5 100%); color: var(--ink); font-family: 'Inter', sans-serif; }
        a { color: inherit; text-decoration: none; }
        .page { max-width: 1220px; margin: 0 auto; padding: 24px 16px 60px; }
        .topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
        .brand { font-size: 24px; font-weight: 800; color: var(--primary); }
        .secure { color: var(--muted); font-size: 13px; font-weight: 600; }
        .promo-banner { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding: 12px 16px; margin-bottom: 16px; border-radius: 14px; background: linear-gradient(90deg, #fff4e8, #ffe7d9); color: #9b3f1d; font-size: 14px; font-weight: 700; border: 1px solid #f6d2bb; }
        .grid { display: grid; grid-template-columns: 1.12fr .88fr; gap: 18px; align-items: start; }
        .card { background: var(--paper); border-radius: 18px; box-shadow: 0 10px 30px rgba(0, 0, 0, .07); overflow: hidden; border: 1px solid #f2e6de; }
        .card__body { padding: 20px; }
        .hero { padding: 16px 18px; background: linear-gradient(90deg, #fff3eb, #fff); border-bottom: 1px solid var(--line); border-left: 4px solid var(--primary); }
        .hero strong { display: block; font-size: 15px; color: #a63a16; }
        .hero span { font-size: 13px; color: var(--muted); }
        .section-title { font-size: 16px; font-weight: 800; margin: 0 0 14px; }
        .section-sub { color: var(--muted); font-size: 13px; margin: -8px 0 14px; }
        .chip-row { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; }
        .chip { padding: 10px 12px; border: 1px solid var(--line); border-radius: 999px; background: #fff; color: var(--ink); font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s ease; }
        .chip.active { border-color: var(--primary); color: var(--primary); background: var(--primary-soft); }
        .cart-item { display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid var(--line); }
        .cart-item:last-child { border-bottom: 0; }
        .cart-item img { width: 70px; height: 70px; object-fit: contain; border-radius: 10px; border: 1px solid var(--line); background: #fff; }
        .cart-item h4 { margin: 0 0 6px; font-size: 14px; }
        .cart-item p { margin: 0; color: var(--muted); font-size: 13px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 12px; }
        .field.full { grid-column: 1 / -1; }
        .field label { font-size: 13px; font-weight: 700; }
        .field input, .field select, .field textarea { width: 100%; border: 1px solid var(--line); border-radius: 10px; padding: 11px 12px; font: inherit; }
        .field textarea { min-height: 92px; resize: vertical; }
        .summary { position: sticky; top: 16px; }
        .summary__line { display: flex; justify-content: space-between; align-items: center; margin: 10px 0; color: var(--muted); font-size: 14px; }
        .summary__total { margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center; font-weight: 800; font-size: 20px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; width: 100%; border: 0; border-radius: 10px; padding: 13px 16px; font-weight: 800; cursor: pointer; margin-top: 14px; }
        .btn-primary { background: linear-gradient(135deg, #ff5d2c, #ee4d2d); color: #fff; box-shadow: 0 8px 16px rgba(238, 77, 45, .18); }
        .notice { padding: 12px 14px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 12px; }
        .notice.error { background: #fff1f0; color: #b42318; }
        .notice.success { background: #ecfdf3; color: #027a48; }
        .mini-note { font-size: 12px; color: var(--muted); margin-top: 8px; }
        @media (max-width: 900px) { .grid { grid-template-columns: 1fr; } .summary { position: static; } }
    </style>
</head>
<body>
    <div class="page">
        <div class="topbar">
            <a class="brand" href="<?= BASE_URL ?>">VietPhone</a>
            <div class="secure">🔒 Thanh toán an toàn</div>
        </div>

        <?php if ($checkoutError) : ?><div class="notice error"><?= e($checkoutError) ?></div><?php endif; ?>
        <?php if ($checkoutSuccess) : ?><div class="notice success"><?= e($checkoutSuccess) ?></div><?php endif; ?>

        <div class="promo-banner">
            <div>🎉 Miễn phí vận chuyển cho đơn từ 500.000đ</div>
            <div>⚡ Giao hàng nhanh trong ngày tại TP.HCM</div>
        </div>

        <div class="grid">
            <div class="card">
                <div class="hero">
                    <div>
                        <strong>Đặt hàng nhanh như trên Shopee</strong>
                        <span>Điền thông tin, chọn phương thức giao hàng và thanh toán trong vài bước.</span>
                    </div>
                </div>
                <div class="card__body">
                    <h3 class="section-title">Thông tin nhận hàng</h3>
                    <p class="section-sub">Bạn có thể chọn địa chỉ giao hàng phù hợp cho từng đơn hàng.</p>
                    <form method="post" action="<?= BASE_URL ?>?act=checkout-place-order">
                        <div class="form-grid">
                            <div class="field">
                                <label>Họ và tên</label>
                                <input type="text" name="receiver_name" value="<?= e($userName) ?>" required>
                            </div>
                            <div class="field">
                                <label>Số điện thoại</label>
                                <input type="text" name="phone" value="<?= e($userPhone) ?>" required>
                            </div>
                            <div class="field full">
                                <label>Địa chỉ nhận hàng</label>
                                <input type="text" name="address" value="<?= e($userAddress) ?>" required>
                            </div>
                            <div class="field full">
                                <label>Loại địa chỉ</label>
                                <select name="address_type">
                                    <option value="home">Nhà</option>
                                    <option value="work">Công ty</option>
                                    <option value="other">Khác</option>
                                </select>
                            </div>
                            <div class="field full">
                                <label>Ghi chú cho shipper</label>
                                <textarea name="note" placeholder="Ví dụ: Giao giờ hành chính, gọi trước khi giao..."></textarea>
                            </div>
                        </div>

                        <h3 class="section-title" style="margin-top: 8px;">Phương thức vận chuyển</h3>
                        <div class="chip-row">
                            <?php foreach ($deliveryOptions as $key => $option) : ?>
                                <label class="chip <?= $selectedShipping === $key ? 'active' : '' ?>">
                                    <input type="radio" name="shipping_method" value="<?= e($key) ?>" <?= $selectedShipping === $key ? 'checked' : '' ?> style="display:none;">
                                    <?= e($option['icon']) ?> <?= e($option['label']) ?> · <?= e($option['desc']) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <h3 class="section-title">Thanh toán</h3>
                        <div class="chip-row">
                            <label class="chip active"><input type="radio" name="payment_method" value="cod" checked style="display:none;">💵 Khi nhận hàng</label>
                            <label class="chip"><input type="radio" name="payment_method" value="bank_transfer" style="display:none;">🏦 Chuyển khoản</label>
                        </div>

                        <button class="btn btn-primary" type="submit">Đặt hàng ngay</button>
                        <div class="mini-note">Bằng cách đặt hàng, bạn đồng ý với điều khoản và chính sách bảo mật của VietPhone.</div>
                    </form>
                </div>
            </div>

            <div class="card summary">
                <div class="card__body">
                    <h3 class="section-title">Giỏ hàng của bạn</h3>
                    <?php foreach ($cartItems as $item) : ?>
                        <div class="cart-item">
                            <img src="<?= e($item['thumbnail'] ?? '') ?>" alt="<?= e($item['name'] ?? '') ?>">
                            <div style="flex:1;">
                                <h4><?= e($item['name'] ?? 'Sản phẩm') ?></h4>
                                <?php if (!empty($item['variant_id'])) : ?>
                                    <p style="margin-bottom:4px; color:#4f46e5; font-weight:700;">Màu: <?= e($item['color'] ?? '') ?> · Dung lượng: <?= e($item['storage'] ?? '') ?></p>
                                    <p style="font-size:11px;">SKU: <?= e($item['sku'] ?? '') ?> · Còn <?= (int) ($item['stock'] ?? 0) ?></p>
                                <?php endif; ?>
                                <p style="margin-top:4px; color:#ee4d2d; font-weight:800;"><?= formatVnd((float) ($item['price'] ?? 0)) ?></p>
                                <div style="display:flex; align-items:center; gap:8px; margin-top:8px;">
                                    <form method="post" action="<?= BASE_URL ?>?act=update-cart" style="display:flex; align-items:center; gap:6px;">
                                        <input type="hidden" name="cart_key" value="<?= e($item['cart_key'] ?? '') ?>">
                                        <button type="submit" name="quantity" value="<?= max(0, (int) ($item['quantity'] ?? 1) - 1) ?>" style="border:1px solid var(--line); background:#fff; border-radius:8px; width:28px; height:28px; cursor:pointer;">−</button>
                                        <span style="min-width:24px; text-align:center; font-weight:700;"><?= (int) ($item['quantity'] ?? 1) ?></span>
                                        <button type="submit" name="quantity" value="<?= min((int) ($item['stock'] ?? 0), (int) ($item['quantity'] ?? 1) + 1) ?>" <?= (int) ($item['quantity'] ?? 1) >= (int) ($item['stock'] ?? 0) ? 'disabled' : '' ?> style="border:1px solid var(--line); background:#fff; border-radius:8px; width:28px; height:28px; cursor:pointer;">+</button>
                                    </form>
                                    <a href="<?= BASE_URL ?>?act=remove-cart-item&amp;cart_key=<?= urlencode($item['cart_key'] ?? '') ?>" style="color:#ee4d2d; font-size:13px; font-weight:700; margin-left:6px;">Xóa</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div style="border-top:1px solid var(--line); padding-top:14px; margin-top:8px;">
                        <h4 style="margin:0 0 10px; font-size:14px; font-weight:700;">🎫 Mã giảm giá</h4>
                        <?php if ($appliedCoupon) : ?>
                            <div style="display:flex; align-items:center; gap:8px; padding:10px 12px; border-radius:8px; background:#ecfdf3; border:1px solid #a7f3d0;">
                                <div style="flex:1;">
                                    <strong style="color:#059669; font-size:13px;"><?= e($appliedCoupon['code']) ?></strong>
                                    <div style="font-size:11px; color:#6b7280;">
                                        Giảm <?= $appliedCoupon['type'] === 'percent' ? e($appliedCoupon['value']) . '%' : formatVnd($appliedCoupon['value']) ?>
                                        <?php if (!empty($appliedCoupon['max_discount'])) : ?> (tối đa <?= formatVnd($appliedCoupon['max_discount']) ?>)<?php endif; ?>
                                        · Tiết kiệm <?= formatVnd($discount) ?>
                                    </div>
                                </div>
                                <a href="<?= BASE_URL ?>?act=remove-coupon" style="color:#ef4444; font-size:12px; font-weight:700; text-decoration:none;">Hủy</a>
                            </div>
                        <?php else : ?>
                            <form method="post" action="<?= BASE_URL ?>?act=apply-coupon" style="display:flex; gap:6px;">
                                <input type="text" name="coupon_code" placeholder="Nhập mã giảm giá" style="flex:1; border:1px solid var(--line); border-radius:8px; padding:9px 10px; font-size:13px; font-family:inherit;">
                                <button type="submit" style="padding:9px 14px; border:1px solid var(--primary); border-radius:8px; background:var(--primary-soft); color:var(--primary); font-weight:700; cursor:pointer; font-size:13px; font-family:inherit; white-space:nowrap;">Áp dụng</button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <div class="summary__line"><span>Tạm tính</span><strong id="subTotalDisplay" data-value="<?= $subTotal ?>"><?= formatVnd($subTotal) ?></strong></div>
                    <div class="summary__line"><span>Phí vận chuyển</span><strong id="shippingFeeDisplay" data-value="<?= $shippingFee ?>"><?= formatVnd($shippingFee) ?></strong></div>
                    <div class="summary__line"><span>Giảm giá</span><strong id="discountDisplay" data-value="<?= $discount ?>">-<?= formatVnd($discount) ?></strong></div>
                    <div class="summary__total"><span>Tổng thanh toán</span><span id="totalDisplay"><?= formatVnd($total) ?></span></div>
                </div>
            </div>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var shippingFees = { standard: 30000, fast: 49000 };

    function fmtVnd(v) {
        return new Intl.NumberFormat('vi-VN').format(v) + '₫';
    }

    function updateTotal() {
        var sub = parseFloat(document.getElementById('subTotalDisplay').dataset.value) || 0;
        var ship = parseFloat(document.getElementById('shippingFeeDisplay').dataset.value) || 0;
        var disc = parseFloat(document.getElementById('discountDisplay').dataset.value) || 0;
        document.getElementById('totalDisplay').textContent = fmtVnd(sub + ship - disc);
    }

    // Shipping method toggle
    document.querySelectorAll('input[name="shipping_method"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.querySelectorAll('input[name="shipping_method"]').forEach(function(r) {
                r.closest('.chip').classList.remove('active');
            });
            this.closest('.chip').classList.add('active');
            var fee = shippingFees[this.value] || 30000;
            var el = document.getElementById('shippingFeeDisplay');
            el.dataset.value = fee;
            el.textContent = fmtVnd(fee);
            updateTotal();
        });
    });

    // Payment method toggle
    document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.querySelectorAll('input[name="payment_method"]').forEach(function(r) {
                r.closest('.chip').classList.remove('active');
            });
            this.closest('.chip').classList.add('active');
        });
    });
});
</script>
</body>
</html>
