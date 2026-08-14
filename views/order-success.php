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
                    <?php if (($lastOrder['payment_method'] ?? '') === 'bank_transfer') : ?>
                        <div class="bank-note">
                            <strong>Thông tin chuyển khoản</strong>
                            <span>Vietcombank · 0123456789 · VIETPHONE</span>
                            <small>Nội dung chuyển khoản: VP<?= (int) $lastOrder['id'] ?> + Số điện thoại</small>
                        </div>
                    <?php endif; ?>
                </section>
                <section class="success-order-items">
                    <h2>Sản phẩm đã đặt</h2>
                    <div class="summary-products">
                        <?php foreach ($lastOrder['items'] as $item) : ?>
<<<<<<< HEAD
                            <div class="summary-product">
                                <img class="product-thumb" src="<?= e(normalizeProductImageUrl($item['thumbnail'] ?? '')) ?>" alt="<?= e($item['name'] ?? 'Sản phẩm') ?>">
                                <div>
=======
                            <div>
                                <img src="<?= e(image_url($item['thumbnail'] ?? '')) ?>" alt="">
                                <span>
>>>>>>> 7cc691c (update staff)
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
