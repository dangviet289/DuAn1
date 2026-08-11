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
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/staff-orders.css?v=20260806">
</head>
<body>
    <div class="panel">
        <?php require __DIR__ . '/_flash.php'; ?>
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
                                        <?= e(orderStatusLabel($order['status'] ?? 'pending')) ?>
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
