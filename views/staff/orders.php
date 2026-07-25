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
    <title>Nhân viên · Danh sách đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: Arial, sans-serif; }
        .panel { max-width: 1200px; margin: 40px auto; background: white; border-radius: 16px; padding: 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        table { font-size: 14px; }
        .badge-status { padding: 6px 12px; border-radius: 999px; font-weight: 600; }
        .status-pending { background: #fef08a; color: #92400e; }
        .status-processing { background: #bfdbfe; color: #1e40af; }
        .status-completed { background: #d1fae5; color: #065f46; }
        .status-cancelled { background: #fee2e2; color: #7f1d1d; }
    </style>
</head>
<body>
    <div class="panel">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>📦 Danh sách đơn hàng</h2>
            <a href="<?= BASE_URL ?>?act=staff-dashboard" class="btn btn-outline-secondary">← Quay lại</a>
        </div>

        <?php if (!empty($orders)) : ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Trạng thái</th>
                            <th>Tổng tiền</th>
                            <th>Ngày tạo</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order) : ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= e($order['full_name'] ?? 'Khách không xác định') ?></td>
                                <td>
                                    <span class="badge-status status-<?= strtolower($order['status']) ?>">
                                        <?= ucfirst($order['status'] ?? 'unknown') ?>
                                    </span>
                                </td>
                                <td><?= number_format($order['total_amount'] ?? 0, 0, ',', '.') ?> đ</td>
                                <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>?act=staff-order-detail&id=<?= $order['id'] ?>" class="btn btn-sm btn-info">Chi tiết</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <div class="alert alert-info">Chưa có đơn hàng nào trong hệ thống.</div>
        <?php endif; ?>
    </div>
</body>
</html>
