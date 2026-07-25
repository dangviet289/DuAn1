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
    <title>Nhân viên · Danh sách khách hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: Arial, sans-serif; }
        .panel { max-width: 1200px; margin: 40px auto; background: white; border-radius: 16px; padding: 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        table { font-size: 14px; }
    </style>
</head>
<body>
    <div class="panel">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>👥 Danh sách khách hàng</h2>
            <a href="<?= BASE_URL ?>?act=staff-dashboard" class="btn btn-outline-secondary">← Quay lại</a>
        </div>

        <?php if (!empty($customers)) : ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tên khách hàng</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Số đơn</th>
                            <th>Tổng chi tiêu</th>
                            <th>Ngày tạo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $customer) : ?>
                            <tr>
                                <td><?= e($customer['full_name']) ?></td>
                                <td><?= e($customer['email']) ?></td>
                                <td><?= e($customer['phone'] ?? 'N/A') ?></td>
                                <td><?= $customer['total_orders'] ?? 0 ?></td>
                                <td><?= number_format($customer['total_spent'] ?? 0, 0, ',', '.') ?> đ</td>
                                <td><?= date('d/m/Y', strtotime($customer['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <div class="alert alert-info">Chưa có khách hàng nào trong hệ thống.</div>
        <?php endif; ?>
    </div>
</body>
</html>
