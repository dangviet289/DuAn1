<?php
$isEdit = ($formMode ?? 'create') === 'edit';
$productId = (int) ($product['id'] ?? $product['product_id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Sản phẩm') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .admin-header { background: #fff; padding: 20px 0; margin-bottom: 28px; box-shadow: 0 2px 8px rgba(15,23,42,.07); }
        .form-container { background: #fff; padding: 28px; border-radius: 16px; box-shadow: 0 10px 30px rgba(15,23,42,.06); }
        .section-box { padding: 20px; border: 1px solid #dee2e6; border-radius: 14px; background: #fafbfc; }
        .variant-row { padding: 16px; border: 1px solid #dce3ec; border-radius: 12px; background: #fff; }
        .variant-number { width: 30px; height: 30px; display: inline-grid; place-items: center; border-radius: 50%; background: #FFF5EC; color: #FD8201; font-weight: 800; }
        .required-note { font-size: 13px; color: #64748b; }
        .current-image { width: 120px; height: 120px; object-fit: contain; border: 1px solid #e5e7eb; border-radius: 10px; background: #fff; }
    </style>
</head>
<body>
<div class="admin-header">
    <div class="container d-flex justify-content-between align-items-center gap-3">
        <div>
            <h1 class="h3 mb-1"><?= e($pageTitle ?? 'Sản phẩm') ?></h1>
            <div class="required-note">Giá hiển thị ngoài danh sách sẽ tự lấy theo phiên bản có giá thấp nhất.</div>
        </div>
        <a href="<?= BASE_URL_ADMIN ?>?act=product-list" class="btn btn-outline-secondary">← Quay lại</a>
    </div>
</div>

<div class="container mb-5">
    <form class="form-container" method="post" action="<?= e($formAction) ?>" enctype="multipart/form-data">
        <?php if ($isEdit) : ?>
            <input type="hidden" name="product_id" value="<?= $productId ?>">
        <?php endif; ?>

        <div class="row g-3">
            <div class="col-md-7">
                <label class="form-label fw-bold" for="name">Tên sản phẩm <span class="text-danger">*</span></label>
                <input class="form-control" id="name" name="name" required value="<?= e($product['name'] ?? '') ?>" placeholder="Ví dụ: iPhone 15 Pro Max">
            </div>
            <div class="col-md-5">
                <label class="form-label fw-bold" for="category_id">Loại sản phẩm <span class="text-danger">*</span></label>
                <select class="form-select" id="category_id" name="category_id" required>
                    <option value="">Chọn loại sản phẩm</option>
                    <?php foreach (($categories ?? []) as $category) : ?>
                        <option value="<?= (int) $category['id'] ?>" <?= (int) ($product['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>>
                            <?= e($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label fw-bold" for="thumbnail">Ảnh đại diện <?= !$isEdit ? '<span class="text-danger">*</span>' : '' ?></label>
                <input class="form-control" type="file" id="thumbnail" name="thumbnail" accept="image/*" <?= !$isEdit ? 'required' : '' ?>>
                <?php if ($isEdit && !empty($product['thumbnail'])) : ?>
                    <div class="mt-3 d-flex align-items-center gap-3">
                        <img class="current-image" src="<?= e($product['thumbnail']) ?>" alt="Ảnh hiện tại">
                        <small class="text-muted">Không chọn ảnh mới thì hệ thống giữ nguyên ảnh này.</small>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <label class="form-label fw-bold" for="description">Mô tả <span class="text-danger">*</span></label>
                <textarea class="form-control" id="description" name="description" rows="5" required placeholder="Nhập mô tả sản phẩm"><?= e($product['description'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="section-box mt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <h2 class="h5 mb-1">Phiên bản màu + dung lượng</h2>
                    <p class="text-muted mb-0 small">Mỗi dòng là một tổ hợp độc lập và có giá, tồn kho riêng.</p>
                </div>
                <button class="btn btn-primary" type="button" id="addVariant">+ Thêm phiên bản</button>
            </div>

            <div id="variantRows" class="d-grid gap-3">
                <?php foreach (($variants ?? []) as $index => $variant) : ?>
                    <div class="variant-row" data-variant-row>
                        <input type="hidden" data-field="id" name="variants[<?= $index ?>][id]" value="<?= (int) ($variant['id'] ?? 0) ?>">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="variant-number" data-variant-number><?= $index + 1 ?></span>
                                <strong>Phiên bản</strong>
                            </div>
                            <button class="btn btn-sm btn-outline-danger" type="button" data-remove-variant>Xóa</button>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Màu <span class="text-danger">*</span></label>
                                <input class="form-control" data-field="color" name="variants[<?= $index ?>][color]" required value="<?= e($variant['color'] ?? '') ?>" placeholder="Titan đen">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Dung lượng <span class="text-danger">*</span></label>
                                <input class="form-control" data-field="storage" name="variants[<?= $index ?>][storage]" required value="<?= e($variant['storage'] ?? '') ?>" placeholder="256GB">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Giá bán <span class="text-danger">*</span></label>
                                <input class="form-control" type="number" min="1" step="1000" data-field="price" name="variants[<?= $index ?>][price]" required value="<?= e($variant['price'] ?? '') ?>" placeholder="25000000">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Tồn kho <span class="text-danger">*</span></label>
                                <input class="form-control" type="number" min="0" step="1" data-field="stock" name="variants[<?= $index ?>][stock]" required value="<?= e($variant['stock'] ?? 0) ?>">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">SKU</label>
                                <input class="form-control" data-field="sku" name="variants[<?= $index ?>][sku]" value="<?= e($variant['sku'] ?? '') ?>" placeholder="Tự tạo">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mt-4">
            <h2 class="h5">Thông số xem chi tiết</h2>
            <p class="text-muted small">Mục để trống sẽ không hiển thị.</p>
            <?php foreach (($specificationFieldGroups ?? []) as $groupName => $fields) : ?>
                <div class="section-box mb-3">
                    <h3 class="h6 mb-3"><?= e($groupName) ?></h3>
                    <div class="row g-3">
                        <?php foreach ($fields as $fieldName => $fieldConfig) : ?>
                            <div class="col-md-6">
                                <label class="form-label" for="specification_<?= e($fieldName) ?>"><?= e($fieldConfig[0]) ?></label>
                                <input class="form-control" id="specification_<?= e($fieldName) ?>" name="specifications[<?= e($fieldName) ?>]" value="<?= e($specificationValues[$fieldName] ?? '') ?>" placeholder="<?= e($fieldConfig[1]) ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button class="btn <?= $isEdit ? 'btn-warning' : 'btn-success' ?> px-4" type="submit"><?= $isEdit ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm' ?></button>
            <a class="btn btn-secondary" href="<?= BASE_URL_ADMIN ?>?act=product-list">Hủy</a>
        </div>
    </form>
</div>

<template id="variantTemplate">
    <div class="variant-row" data-variant-row>
        <input type="hidden" data-field="id" value="0">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center gap-2"><span class="variant-number" data-variant-number></span><strong>Phiên bản</strong></div>
            <button class="btn btn-sm btn-outline-danger" type="button" data-remove-variant>Xóa</button>
        </div>
        <div class="row g-3">
            <div class="col-md-3"><label class="form-label">Màu <span class="text-danger">*</span></label><input class="form-control" data-field="color" required placeholder="Titan đen"></div>
            <div class="col-md-2"><label class="form-label">Dung lượng <span class="text-danger">*</span></label><input class="form-control" data-field="storage" required placeholder="256GB"></div>
            <div class="col-md-3"><label class="form-label">Giá bán <span class="text-danger">*</span></label><input class="form-control" type="number" min="1" step="1000" data-field="price" required placeholder="25000000"></div>
            <div class="col-md-2"><label class="form-label">Tồn kho <span class="text-danger">*</span></label><input class="form-control" type="number" min="0" step="1" data-field="stock" required value="0"></div>
            <div class="col-md-2"><label class="form-label">SKU</label><input class="form-control" data-field="sku" placeholder="Tự tạo"></div>
        </div>
    </div>
</template>

<script>
(function () {
    const rows = document.getElementById('variantRows');
    const template = document.getElementById('variantTemplate');

    function renumber() {
        const allRows = rows.querySelectorAll('[data-variant-row]');
        allRows.forEach(function (row, index) {
            row.querySelector('[data-variant-number]').textContent = index + 1;
            row.querySelectorAll('[data-field]').forEach(function (input) {
                input.name = 'variants[' + index + '][' + input.dataset.field + ']';
            });
            const removeButton = row.querySelector('[data-remove-variant]');
            removeButton.disabled = allRows.length === 1;
        });
    }

    document.getElementById('addVariant').addEventListener('click', function () {
        rows.appendChild(template.content.cloneNode(true));
        renumber();
    });

    rows.addEventListener('click', function (event) {
        const button = event.target.closest('[data-remove-variant]');
        if (!button) return;
        const allRows = rows.querySelectorAll('[data-variant-row]');
        if (allRows.length <= 1) return;
        button.closest('[data-variant-row]').remove();
        renumber();
    });

    renumber();
})();
</script>
</body>
</html>
