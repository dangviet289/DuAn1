<?php
$lastOrder = $_SESSION['last_order'] ?? null;
$successMsg = $_SESSION['checkout_success'] ?? 'Đặt hàng thành công.';
unset($_SESSION['checkout_success'], $_SESSION['last_order']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt hàng thành công - VietPhone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/order-success.css?v=20260806">
</head>
<body>
<?php include './views/components/header.php'; ?>
<main class="success-shell">
    <section class="success-card">
        <div class="success-icon" aria-hidden="true">✓</div>
        <span class="eyebrow">Hoàn tất</span>
        <h1>Đặt hàng thành công!</h1>
        <p class="success-message"><?= e($successMsg) ?> Chúng tôi sẽ sớm liên hệ xác nhận.</p>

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
                        <div class="bank-note"><strong>Thông tin chuyển khoản</strong><span>Vietcombank · 0123456789 · VIETPHONE</span><small>Nội dung: VP<?= (int) $lastOrder['id'] ?> + Số điện thoại</small></div>
                    <?php endif; ?>
                </section>
                <section>
                    <h2>Sản phẩm đã đặt</h2>
                    <div class="success-products">
                        <?php foreach ($lastOrder['items'] as $item) : ?>
                            <div><img src="<?= e($item['thumbnail'] ?? '') ?>" alt=""><span><strong><?= e($item['name'] ?? 'Sản phẩm') ?></strong><small><?= e(implode(' · ', array_filter([$item['color'] ?? '', $item['storage'] ?? '']))) ?> · x<?= (int) ($item['quantity'] ?? 1) ?></small></span><b><?= formatVnd(($item['price'] ?? 0) * ($item['quantity'] ?? 1)) ?></b></div>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>
        <?php else : ?>
            <p class="missing-order">Thông tin đơn hàng đã được lưu trong mục “Đơn hàng của tôi”.</p>
        <?php endif; ?>

        <div class="success-actions"><a class="primary" href="<?= BASE_URL ?>?act=my-orders">Xem đơn hàng của tôi</a><a href="<?= BASE_URL ?>?act=products">Tiếp tục mua sắm</a></div>
    </section>
</main>
<?php include './views/components/footer.php'; ?>
</body>
</html>
