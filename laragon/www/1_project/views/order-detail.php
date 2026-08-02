<?php require_once __DIR__ . '/../commons/function.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .detail-card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 6px 18px rgba(0,0,0,.06); }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="detail-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Đơn hàng #<?= (int) $order['id'] ?></h2>
                <p class="text-muted mb-0">Ngày đặt: <?= htmlspecialchars($order['created_at'] ?? '') ?></p>
            </div>
            <a href="<?= BASE_URL ?>?act=my-orders" class="btn btn-outline-secondary">Quay lại</a>
        </div>

        <div class="row g-4">
            <div class="col-md-7">
                <h5 class="fw-bold mb-3">Sản phẩm</h5>
                <?php foreach ($order['items'] as $item): ?>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span><?= htmlspecialchars($item['product_name'] ?? 'Sản phẩm') ?></span>
                        <span class="text-muted">x<?= (int) ($item['quantity'] ?? 1) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="col-md-5">
                <h5 class="fw-bold mb-3">Thông tin nhận hàng</h5>
                <p class="mb-2"><strong>Người nhận:</strong> <?= htmlspecialchars($order['receiver_name'] ?? '') ?></p>
                <p class="mb-2"><strong>SĐT:</strong> <?= htmlspecialchars($order['phone'] ?? '') ?></p>
                <p class="mb-2"><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['address'] ?? '') ?></p>
                <p class="mb-2"><strong>Ghi chú:</strong> <?= htmlspecialchars($order['note'] ?? '-') ?></p>
                <p class="mb-2"><strong>Thanh toán:</strong> <?= htmlspecialchars($order['payment_method'] ?? 'cod') ?></p>
                <p class="mb-2"><strong>Trạng thái:</strong> <?= htmlspecialchars($order['status'] ?? 'pending') ?></p>
                <p class="mb-0"><strong>Tổng tiền:</strong> <?= formatVnd($order['total_price'] ?? 0) ?></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
