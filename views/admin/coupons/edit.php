<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Sửa khuyến mãi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --crate-green: #1F3D2B; --crate-green-light: #2C5039; --papaya: #E8743B; --papaya-dark: #C85A26; --cream: #FAF7F0; --paper: #FFFFFF; --ink: #24302A; --ink-soft: #6B7A70; --line: #E7E1D4; --radius: 14px; }
        body { background: var(--cream); color: var(--ink); font-family: 'Manrope', system-ui, sans-serif; margin: 0; }
        h1, h2, h3 { font-family: 'Fraunces', Georgia, serif; }
        .page-shell { min-height: 100vh; padding: 32px 20px 48px; }
        .container-card { max-width: 980px; margin: 0 auto; background: var(--paper); border: 1px solid var(--line); border-radius: var(--radius); box-shadow: 0 8px 24px rgba(31, 61, 43, 0.06); }
        .page-head { padding: 24px 28px; border-bottom: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
        .page-head h1 { margin: 0; font-size: 26px; color: var(--crate-green); }
        .page-head p { margin: 6px 0 0; color: var(--ink-soft); }
        .page-body { padding: 28px; }
        .form-label { font-weight: 600; color: var(--crate-green); }
        .form-control, .form-select { border-radius: 10px; border: 1px solid var(--line); padding: 10px 12px; }
        .btn-primary { background: var(--papaya); border-color: var(--papaya); }
        .btn-primary:hover { background: var(--papaya-dark); border-color: var(--papaya-dark); }
    </style>
</head>
<body>
<div class="page-shell">
    <div class="container-card">
        <div class="page-head">
            <div>
                <h1>Sửa khuyến mãi</h1>
                <p>Cập nhật thông tin mã giảm giá hiện có.</p>
            </div>
            <a href="<?= BASE_URL_ADMIN ?>?act=coupon-list" class="btn btn-outline-secondary">← Quay lại</a>
        </div>
        <div class="page-body">
            <form method="POST" action="<?= BASE_URL_ADMIN ?>?act=coupon-update">
                <input type="hidden" name="coupon_id" value="<?= (int) ($coupon['id'] ?? 0) ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Code</label>
                        <input type="text" class="form-control" name="code" value="<?= htmlspecialchars($coupon['code'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type</label>
                        <select class="form-select" name="type">
                            <option value="percent" <?= (($coupon['type'] ?? '') === 'percent') ? 'selected' : '' ?>>percent</option>
                            <option value="fixed" <?= (($coupon['type'] ?? '') === 'fixed') ? 'selected' : '' ?>>fixed</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Value</label>
                        <input type="number" class="form-control" name="value" min="0" step="0.01" value="<?= htmlspecialchars($coupon['value'] ?? 0) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Từ ngày</label>
                        <input type="date" class="form-control" name="start_date" value="<?= !empty($coupon['start_date']) ? date('Y-m-d', strtotime($coupon['start_date'])) : '' ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Đến ngày</label>
                        <input type="date" class="form-control" name="end_date" value="<?= !empty($coupon['end_date']) ? date('Y-m-d', strtotime($coupon['end_date'])) : (!empty($coupon['expired_at']) ? date('Y-m-d', strtotime($coupon['expired_at'])) : '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Min order value</label>
                        <input type="number" class="form-control" name="min_order_value" min="0" step="0.01" value="<?= htmlspecialchars($coupon['min_order_value'] ?? 0) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Max discount</label>
                        <input type="number" class="form-control" name="max_discount" min="0" step="0.01" value="<?= htmlspecialchars($coupon['max_discount'] ?? 0) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="quantity" min="0" step="1" value="<?= htmlspecialchars($coupon['quantity'] ?? 0) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Used</label>
                        <input type="number" class="form-control" name="used" min="0" step="1" value="<?= htmlspecialchars($coupon['used'] ?? 0) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hoạt động</label>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="is_active" <?= ((int) ($coupon['is_active'] ?? 0) === 1) ? 'checked' : '' ?>>
                            <label class="form-check-label">Kích hoạt</label>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Cập nhật khuyến mãi</button>
                    <a href="<?= BASE_URL_ADMIN ?>?act=coupon-list" class="btn btn-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
