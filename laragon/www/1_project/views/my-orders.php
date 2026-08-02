<?php require_once __DIR__ . '/../commons/function.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng của tôi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .order-card { background: #fff; border-radius: 12px; padding: 20px; margin-bottom: 16px; box-shadow: 0 6px 18px rgba(0,0,0,.06); }
        .status-badge { display: inline-block; padding: 6px 10px; border-radius: 999px; font-size: 12px; font-weight: bold; }
        .status-pending { background: #fff4e5; color: #c96a00; }
    </style>
</head>
<body>
<div class="container py-5">
    <h2 class="fw-bold mb-4">Đơn hàng của tôi</h2>
    <?php if (empty($orders)): ?>
        <div class="order-card text-center">
            <p class="mb-3">Bạn chưa có đơn hàng nào.</p>
            <a href="<?= BASE_URL ?>" class="btn btn-primary">Mua sắm ngay</a>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-1">Đơn hàng #<?= (int) $order['id'] ?></h5>
                        <div class="text-muted">Ngày: <?= htmlspecialchars($order['created_at'] ?? '') ?></div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="status-badge status-pending"><?= htmlspecialchars($order['status'] ?? 'pending') ?></span>
                        <a href="<?= BASE_URL ?>?act=order-detail&id=<?= (int) $order['id'] ?>" class="btn btn-sm btn-outline-primary">Xem chi tiết</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8">
                        <?php foreach ($order['items'] as $item): ?>
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span>
                                    <?= htmlspecialchars($item['product_name'] ?? 'Sản phẩm') ?>
                                    <?php if (!empty($item['color']) || !empty($item['storage'])) : ?>
                                        <small class="text-muted d-block">Màu: <?= htmlspecialchars($item['color'] ?? '-') ?> · Dung lượng: <?= htmlspecialchars($item['storage'] ?? '-') ?></small>
                                    <?php endif; ?>
                                </span>
                                <span class="text-muted">x<?= (int) ($item['quantity'] ?? 1) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <p class="mb-1"><strong>Tổng tiền:</strong> <?= formatVnd($order['total_price'] ?? 0) ?></p>
                        <p class="mb-1"><strong>Thanh toán:</strong> <?= htmlspecialchars($order['payment_method'] ?? 'cod') ?></p>
                        <p class="mb-0"><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['address'] ?? '') ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>
