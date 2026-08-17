<?php
$pageTitle = 'Đặt hàng thành công - VietPhone';
$pageCss = ['order-success.css'];
$checkoutStep = 3;
$successMsg = $successMsg ?? 'Đặt hàng thành công!';
$lastOrder = $lastOrder ?? null;
storefrontComponent('storefront-head', compact('pageTitle', 'pageCss'));
include PATH_ROOT . 'views/components/header.php';
?>
<main class="success-shell storefront-page">
    <?php storefrontComponent('checkout-steps', compact('checkoutStep')); ?>
    <section class="success-card">
        <div class="success-icon" aria-hidden="true">✓</div>
        <span class="eyebrow">Hoàn tất</span>
        <h1>Cảm ơn bạn đã đặt hàng!</h1>
        <p class="success-message"><?= e($successMsg) ?> Chúng tôi sẽ liên hệ xác nhận trong thời gian sớm nhất.</p>

        <?php if ($lastOrder) : ?>
            <div class="success-grid">
                <section>
                    <h2>Thông tin đơn hàng</h2>
                    <dl>
                        <dt>Mã đơn hàng</dt><dd>#<?= (int) $lastOrder['id'] ?></dd>
                        <dt>Người nhận</dt><dd><?= e($lastOrder['receiver_name']) ?></dd>
                        <dt>Địa chỉ</dt><dd><?= e($lastOrder['address']) ?></dd>
                        <dt>Thanh toán</dt><dd><?= e(paymentMethodLabel($lastOrder['payment_method'])) ?></dd>
                        <dt>Tổng tiền</dt><dd class="success-total"><?= formatVnd($lastOrder['total']) ?></dd>
                    </dl>
                    <?php if (($lastOrder['payment_method'] ?? '') === 'bank_transfer') :
                        $qrTotal = (float) ($lastOrder['total'] ?? 0);
                        $qrMemo = 'VP' . ((int) $lastOrder['id']);
                        $qrUrl = 'https://img.vietqr.io/image/VCB-0123456789-compact2.png?amount=' . $qrTotal . '&addInfo=' . urlencode($qrMemo) . '&accountName=VIETPHONE';
                    ?>
                        <div class="bank-note" style="display:flex;gap:16px;align-items:center;background:#f8fafc;padding:16px;border-radius:12px;border:1px solid #cbd5e1;margin-top:16px;">
                            <img src="<?= e($qrUrl) ?>" alt="VietQR" style="width:110px;height:auto;border-radius:8px;border:1px solid #e2e8f0;">
                            <div>
                                <strong style="display:block;color:#0f172a;margin-bottom:4px;">✓ Đã xác nhận chuyển khoản ngân hàng</strong>
                                <span style="display:block;font-size:13px;color:#334155;">Ngân hàng: <b>Vietcombank</b> · STK: <b>0123456789</b></span>
                                <span style="display:block;font-size:13px;color:#334155;">Chủ TK: <b>VIETPHONE</b></span>
                                <small style="color:#2563eb;font-weight:600;">Nội dung CK: <?= e($qrMemo) ?></small>
                            </div>
                        </div>
                    <?php endif; ?>
                </section>
                <section class="success-order-items">
                    <h2>Sản phẩm đã đặt</h2>
                    <div class="summary-products">
                        <?php foreach ($lastOrder['items'] as $item) : ?>
                            <div class="summary-product">
                                <img class="product-thumb" src="<?= e(normalizeProductImageUrl($item['thumbnail'] ?? '')) ?>" alt="<?= e($item['name'] ?? 'Sản phẩm') ?>">
                                <div>
                                    <strong><?= e($item['name'] ?? 'Sản phẩm') ?></strong>
                                    <span><?= e(implode(' · ', array_filter([$item['color'] ?? '', $item['storage'] ?? '']))) ?> · x<?= (int) ($item['quantity'] ?? 1) ?></span>
                                </div>
                                <b><?= formatVnd(($item['price'] ?? 0) * ($item['quantity'] ?? 1)) ?></b>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>
        <?php else : ?>
            <p class="missing-order">Thông tin đơn hàng đã được lưu trong mục “Đơn hàng của tôi”.</p>
        <?php endif; ?>

        <div class="success-actions">
            <a class="primary" href="<?= BASE_URL ?>?act=order-detail&amp;id=<?= (int) ($lastOrder['id'] ?? 0) ?>">Xem chi tiết đơn</a>
            <a href="<?= BASE_URL ?>?act=my-orders">Đơn hàng của tôi</a>
            <a href="<?= BASE_URL ?>?act=products">Tiếp tục mua sắm</a>
        </div>
    </section>
</main>
<?php include PATH_ROOT . 'views/components/footer.php'; ?>
</body>
</html>
