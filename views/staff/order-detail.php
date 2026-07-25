<?php
if (empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '?act=login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhân viên · Chi tiết đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: Arial, sans-serif; }
        .panel { max-width: 1000px; margin: 40px auto; background: white; border-radius: 16px; padding: 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .info-section { background: #f8fafc; border-radius: 12px; padding: 16px; margin-bottom: 16px; }
        .label-info { font-weight: 600; color: #555; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        table { font-size: 14px; }
    </style>
</head>
<body>
    <div class="panel">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>📋 Chi tiết đơn hàng #<?= $order['id'] ?></h2>
            <a href="<?= BASE_URL ?>?act=staff-orders" class="btn btn-outline-secondary">← Quay lại</a>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="info-section">
                    <div class="label-info">Khách hàng</div>
                    <p class="mb-0"><?= e($order['full_name']) ?></p>
                    <p class="text-muted mb-0"><?= e($order['email']) ?></p>
                    <p class="text-muted"><?= e($order['phone']) ?></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-section">
                    <div class="label-info">Thông tin đơn hàng</div>
                    <p><strong>Trạng thái:</strong> <?= ucfirst($order['status']) ?></p>
                    <p><strong>Ngày tạo:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                    <p><strong>Tổng tiền:</strong> <?= number_format($order['total_amount'], 0, ',', '.') ?> đ</p>
                </div>
            </div>
        </div>

        <h5 class="mt-4 mb-3">Sản phẩm trong đơn hàng</h5>
        <?php if (!empty($items)) : ?>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Giá</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item) : ?>
                            <tr>
                                <td><?= e($item['product_name'] ?? 'Sản phẩm không xác định') ?></td>
                                <td><?= $item['quantity'] ?></td>
                                <td><?= number_format($item['price'], 0, ',', '.') ?> đ</td>
                                <td><?= number_format($item['quantity'] * $item['price'], 0, ',', '.') ?> đ</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
