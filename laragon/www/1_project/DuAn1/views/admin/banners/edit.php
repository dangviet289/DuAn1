<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Chỉnh sửa banner</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin-banners-edit.css?v=20260806">
</head>

<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-word">VietPhone</span>
            </div>
            <nav>
                <a href="<?= BASE_URL_ADMIN ?>?act=product-list">🧺 Sản phẩm</a>
                <a href="<?= BASE_URL_ADMIN ?>banners.php?act=list" class="active">🖼️ Banner</a>
                <a href="<?= BASE_URL_ADMIN ?>?act=order-list">📦 Đơn hàng</a>
                <a href="<?= BASE_URL_ADMIN ?>?act=user-list">👤 Khách hàng</a>
                <a href="<?= BASE_URL_ADMIN ?>?act=coupon-list">🏷️ Khuyến mãi</a>
            </nav>
            <div class="back-home">
                <a href="<?= BASE_URL ?>">← Về trang chủ</a>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <div>
                    <div class="eyebrow">Chỉnh sửa banner</div>
                    <h1>Banner hiện tại</h1>
                    <p>Cập nhật nội dung hoặc trạng thái banner hiển thị trên trang chủ.</p>
                </div>
                <a href="<?= BASE_URL_ADMIN ?>banners.php?act=list" class="btn btn-outline-secondary">← Quay lại danh sách</a>
            </div>

            <div class="form-card">
                <h2>Thông tin banner</h2>
                <form method="POST" action="<?= BASE_URL_ADMIN ?>banners.php?act=update">
                    <input type="hidden" name="id" value="<?= (int) $banner['id'] ?>">

                    <div class="row g-4">
                        <div class="col-lg-8">
                            <label class="form-label">URL ảnh banner <span class="text-danger">*</span></label>
                            <input type="text" name="image" id="imageUrl" class="form-control" required value="<?= e($banner['image']) ?>">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Thứ tự hiển thị</label>
                            <input type="number" min="0" name="sort_order" class="form-control" value="<?= (int) $banner['sort_order'] ?>">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Tiêu đề</label>
                            <input type="text" name="title" class="form-control" value="<?= e($banner['title'] ?? '') ?>">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Link</label>
                            <input type="text" name="link" class="form-control" value="<?= e($banner['link'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= (int) $banner['is_active'] === 1 ? 'checked' : '' ?> >
                                <label class="form-check-label" for="is_active">Hiển thị banner</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div>
                                <div class="text-muted">Xem trước ảnh banner</div>
                                <img id="previewImage" class="img-preview" src="<?= e($banner['image']) ?>" alt="Preview banner">
                            </div>
                        </div>
                    </div>

                    <div class="panel-footer">
                        <button type="submit" class="btn btn-warning">Cập nhật banner</button>
                        <a href="<?= BASE_URL_ADMIN ?>banners.php?act=list" class="btn btn-outline-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        const imageUrl = document.getElementById('imageUrl');
        const previewImage = document.getElementById('previewImage');

        imageUrl.addEventListener('input', function () {
            const url = this.value.trim();
            previewImage.src = url || '<?= e($banner['image']) ?>';
            previewImage.style.display = url ? 'block' : 'none';
        });
    </script>
</body>

</html>
