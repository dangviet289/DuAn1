<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Thêm khuyến mãi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin-coupons-create.css?v=20260806">
</head>
<body>
<div class="page-shell">
    <div class="container-card">
        <div class="page-head">
            <div>
                <h1>Thêm khuyến mãi</h1>
                <p>Tạo mã giảm giá mới cho các đơn hàng.</p>
            </div>
            <a href="<?= BASE_URL_ADMIN ?>?act=coupon-list" class="btn btn-outline-secondary">← Quay lại</a>
        </div>
        <div class="page-body">
            <form method="POST" action="<?= BASE_URL_ADMIN ?>?act=coupon-store">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Code</label>
                        <input type="text" class="form-control" name="code" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type</label>
                        <select class="form-select" name="type">
                            <option value="percent">percent</option>
                            <option value="fixed">fixed</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Value</label>
                        <input type="number" class="form-control" name="value" min="0" step="0.01" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Từ ngày</label>
                        <input type="date" class="form-control" name="start_date">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Đến ngày</label>
                        <input type="date" class="form-control" name="end_date">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Min order value</label>
                        <input type="number" class="form-control" name="min_order_value" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Max discount</label>
                        <input type="number" class="form-control" name="max_discount" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="quantity" min="0" step="1">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Used</label>
                        <input type="number" class="form-control" name="used" min="0" step="1">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hoạt động</label>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="is_active" checked>
                            <label class="form-check-label">Kích hoạt</label>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Lưu khuyến mãi</button>
                    <a href="<?= BASE_URL_ADMIN ?>?act=coupon-list" class="btn btn-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
