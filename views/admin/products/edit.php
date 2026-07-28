<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Chỉnh sửa sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f5f5f5;
        }
        .admin-header {
            background-color: #fff;
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .form-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>
    <div class="admin-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="mb-0">Admin - Chỉnh sửa sản phẩm</h1>
                </div>
                <div>
                    <a href="<?= BASE_URL_ADMIN ?>?act=product-list" class="btn btn-secondary">← Quay lại</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="form-container">
                    <form method="POST" action="<?= BASE_URL_ADMIN ?>?act=product-update" enctype="multipart/form-data">
                        <input type="hidden" name="product_id" value="<?= $product['product_id'] ?? $product['id'] ?? '' ?>">

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <strong>Tên sản phẩm <span class="text-danger">*</span></strong>
                            </label>
                            <input type="text" class="form-control" id="name" name="name" required 
                                   value="<?= htmlspecialchars($product['name'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label">
                                <strong>Loại <span class="text-danger">*</span></strong>
                            </label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Chọn loại sản phẩm</option>
                                <?php if (!empty($categories)) : ?>
                                    <?php foreach ($categories as $category) : ?>
                                        <option value="<?= (int) $category['id'] ?>"
                                            <?= ((int) ($product['category_id'] ?? 0) === (int) $category['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($category['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="thumbnail" class="form-label">
                                <strong>Ảnh <span class="text-danger">*</span></strong>
                            </label>
                            <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">
                            <?php if (!empty($product['thumbnail'])) : ?>
                                <div class="mt-2">
                                    <small class="text-muted">Ảnh hiện tại:</small><br>
                                    <img src="<?= htmlspecialchars($product['thumbnail']) ?>" alt="Current thumbnail" style="max-width: 120px; max-height: 120px; object-fit: cover; border-radius: 8px; margin-top: 6px;">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">
                                <strong>Giá gốc <span class="text-danger">*</span></strong>
                            </label>
                            <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" required 
                                   value="<?= htmlspecialchars($product['price'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label for="sale_price" class="form-label">
                                <strong>Giá sale <span class="text-danger">*</span></strong>
                            </label>
                            <input type="number" class="form-control" id="sale_price" name="sale_price" min="0" step="0.01" required 
                                   value="<?= htmlspecialchars($product['sale_price'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <strong>Miêu tả <span class="text-danger">*</span></strong>
                            </label>
                            <textarea class="form-control" id="description" name="description" rows="4" required><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">
                                ✏️ Cập nhật sản phẩm
                            </button>
                            <a href="<?= BASE_URL_ADMIN ?>?act=product-list" class="btn btn-secondary">
                                Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
