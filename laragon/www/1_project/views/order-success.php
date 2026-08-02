<?php
require_once __DIR__ . '/../commons/function.php';
$lastOrder = $_SESSION['last_order'] ?? null;
$successMsg = $_SESSION['checkout_success'] ?? 'Đặt hàng thành công.';
unset($_SESSION['checkout_success']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt hàng thành công</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; font-family: Arial, sans-serif; }
        .success-card { max-width: 900px; margin: 50px auto; background: #fff; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,.08); padding: 32px; }
        .success-icon { width: 72px; height: 72px; border-radius: 50%; background: #1fae5b; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 32px; margin-bottom: 16px; }
        .info-box { background: #f8f8f8; border: 1px solid #eee; border-radius: 12px; padding: 16px; margin-top: 16px; }
        .btn-primary-custom { background: #FD8201; border-color: #FD8201; }
        .btn-primary-custom:hover { background: #D86D00; border-color: #D86D00; }
    </style>
</head>
<body>
<div class="container">
    <div class="success-card">
        <div class="success-icon">✓</div>
        <h2 class="fw-bold text-success">Đặt hàng thành công!</h2>
        <p class="text-muted mb-4"><?= htmlspecialchars($successMsg) ?></p>

        <?php if ($lastOrder): ?>
            <div class="row g-3">
                <div class="col-md-7">
                    <div class="info-box">
                        <h5 class="fw-bold mb-3">Thông tin đơn hàng</h5>
                        <p class="mb-2"><strong>Mã đơn hàng:</strong> #<?= (int) $lastOrder['id'] ?></p>
                        <p class="mb-2"><strong>Người nhận:</strong> <?= htmlspecialchars($lastOrder['receiver_name']) ?></p>
                        <p class="mb-2"><strong>Địa chỉ:</strong> <?= htmlspecialchars($lastOrder['address']) ?></p>
                        <p class="mb-2"><strong>Thanh toán:</strong> <?= htmlspecialchars(ucfirst($lastOrder['payment_method'])) ?></p>
                        <p class="mb-0"><strong>Tổng tiền:</strong> <?= formatVnd($lastOrder['total']) ?></p>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="info-box">
                        <h5 class="fw-bold mb-3">Sản phẩm đã đặt</h5>
                        <?php foreach ($lastOrder['items'] as $item): ?>
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <span>
                                    <?= htmlspecialchars($item['name'] ?? 'Sản phẩm') ?>
                                    <?php if (!empty($item['color']) || !empty($item['storage'])) : ?>
                                        <small class="text-muted d-block">Màu: <?= htmlspecialchars($item['color'] ?? '-') ?> · Dung lượng: <?= htmlspecialchars($item['storage'] ?? '-') ?></small>
                                    <?php endif; ?>
                                </span>
                                <span class="text-muted">x<?= (int) ($item['quantity'] ?? 1) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="mt-4 d-flex gap-2 flex-wrap">
            <a href="<?= BASE_URL ?>" class="btn btn-primary-custom text-white">Tiếp tục mua sắm</a>
            <a href="<?= BASE_URL ?>?act=my-orders" class="btn btn-outline-primary">Xem đơn hàng</a>
            <a href="<?= BASE_URL ?>?act=checkout" class="btn btn-outline-secondary">Quay lại giỏ hàng</a>
        </div>
    </div>
</div>
</body>
</html>
