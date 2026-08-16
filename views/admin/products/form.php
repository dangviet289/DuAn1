<?php
$isEdit = ($formMode ?? 'create') === 'edit';
$productId = (int) ($product['product_id'] ?? $product['id'] ?? 0);
$productImages = $productImages ?? getProductImageLibrary();
$currentThumbnail = (string) ($product['thumbnail'] ?? '');
$variantCount = count($variants ?? []);
$totalStock = 0;
foreach ($variants ?? [] as $variant) {
    $totalStock += (int) ($variant['stock'] ?? 0);
}

adminComponent('head', [
    'adminPageTitle' => ($pageTitle ?? 'Sản phẩm') . ' — VietPhone Admin',
    'adminActiveNav' => 'products',
    'adminUseBootstrap' => true,
    'adminFormPage' => true,
]);
adminComponent('sidebar');
?>
<main>
    <div class="page-header">
        <div>
            <?php if ($isEdit) : ?>
                <div class="edit-badge">Chỉnh sửa · #<?= $productId ?></div>
            <?php else : ?>
                <div class="edit-badge">Thêm mới</div>
            <?php endif; ?>
            <div class="eyebrow">Quản trị sản phẩm</div>
            <h1><?= e($pageTitle ?? 'Sản phẩm') ?></h1>
            <div class="subtitle">Cập nhật thông tin hiển thị trên cửa hàng và quản lý phiên bản bán.</div>
        </div>
        <a href="<?= BASE_URL_ADMIN ?>?act=product-list" class="btn-back">← Danh sách sản phẩm</a>
    </div>

    <?php $formAction = $formAction ?? BASE_URL . '?act=admin-product-save'; ?>
    <form method="post" action="<?= e($formAction) ?>" enctype="multipart/form-data" id="productForm">
        <?php if ($isEdit) : ?>
            <input type="hidden" name="product_id" value="<?= $productId ?>">
        <?php endif; ?>
        <input type="hidden" name="thumbnail_url" id="thumbnailUrl" value="<?= e($currentThumbnail) ?>">

        <div class="admin-edit-grid">
            <div>
                <section class="form-section">
                    <div class="form-section__head">
                        <div>
                            <h2>Thông tin cơ bản</h2>
                            <p>Tên, danh mục và mô tả sản phẩm.</p>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label" for="name">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input class="form-control" id="name" name="name" required value="<?= e($product['name'] ?? '') ?>" placeholder="Ví dụ: iPhone 15 Pro Max">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label" for="category_id">Loại sản phẩm <span class="text-danger">*</span></label>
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
                            <label class="form-label" for="description">Mô tả <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="5" required placeholder="Nhập mô tả sản phẩm"><?= e($product['description'] ?? '') ?></textarea>
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <div class="form-section__head">
                        <div>
                            <h2>Ảnh sản phẩm</h2>
                            <p>Chọn từ thư viện imageSanPham hoặc tải ảnh mới lên.</p>
                        </div>
                    </div>

                    <div class="image-picker-tabs">
                        <button type="button" class="image-picker-tab active" data-tab="library">Thư viện ảnh</button>
                        <button type="button" class="image-picker-tab" data-tab="upload">Tải ảnh lên</button>
                    </div>

                    <div class="image-picker-panel active" data-panel="library">
                        <?php if (!empty($productImages)) : ?>
                            <div class="image-library" id="imageLibrary">
                                <?php foreach ($productImages as $image) : ?>
                                    <button type="button"
                                        class="image-library-item<?= $currentThumbnail === $image['url'] ? ' is-selected' : '' ?>"
                                        data-image-url="<?= e($image['url']) ?>"
                                        title="<?= e($image['name']) ?>">
                                        <img src="<?= e($image['url']) ?>" alt="">
                                        <span><?= e($image['name']) ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php else : ?>
                            <p class="text-muted mb-0">Chưa có ảnh trong thư mục uploads/imageSanPham.</p>
                        <?php endif; ?>
                    </div>

                    <div class="image-picker-panel" data-panel="upload">
                        <div class="upload-drop">
                            <label class="form-label" for="thumbnail">Chọn file ảnh <?= !$isEdit ? '<span class="text-danger">*</span>' : '' ?></label>
                            <input class="form-control" type="file" id="thumbnail" name="thumbnail" accept="image/*">
                            <small>JPG, PNG, WEBP. Nếu không chọn file mới, hệ thống giữ ảnh đang dùng.</small>
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <div class="form-section__head">
                        <div>
                            <h2>Phiên bản màu + dung lượng</h2>
                            <p>Mỗi dòng là một tổ hợp độc lập với giá, tồn kho và ảnh riêng.</p>
                        </div>
                        <button class="btn btn-primary btn-sm" type="button" id="addVariant">+ Thêm phiên bản</button>
                    </div>

                    <div id="variantRows" class="d-grid gap-3">
                        <?php foreach (($variants ?? []) as $index => $variant) : ?>
                            <?php require __DIR__ . '/_variant-row.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="form-section">
                    <div class="form-section__head">
                        <div>
                            <h2>Thông số kỹ thuật</h2>
                            <p>Trường để trống sẽ không hiển thị ở trang chi tiết.</p>
                        </div>
                    </div>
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
                </section>

                <div class="form-actions-sticky">
                    <span class="hint">Kiểm tra giá và tồn kho trước khi lưu.</span>
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-primary px-4" type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Thêm sản phẩm' ?></button>
                        <a class="btn btn-secondary" href="<?= BASE_URL_ADMIN ?>?act=product-list">Hủy</a>
                    </div>
                </div>
            </div>

            <aside class="form-sticky-aside">
                <div class="preview-card">
                    <h3>Xem trước</h3>
                    <div class="preview-image-wrap<?= $currentThumbnail === '' ? ' is-empty' : '' ?>" id="previewImageWrap">
                        <?php if ($currentThumbnail !== '') : ?>
                            <img id="previewImage" src="<?= e(image_url($currentThumbnail)) ?>" alt="">
                        <?php else : ?>
                            <span id="previewPlaceholder">Chưa chọn ảnh</span>
                            <img id="previewImage" src="" alt="" hidden>
                        <?php endif; ?>
                    </div>
                    <div class="preview-meta">
                        <div><span>Tên</span><strong id="previewName"><?= e($product['name'] ?? '—') ?></strong></div>
                        <div><span>Phiên bản</span><strong id="previewVariants"><?= $variantCount ?></strong></div>
                        <div><span>Tổng tồn</span><strong id="previewStock"><?= $totalStock ?></strong></div>
                    </div>
                </div>

                <?php if ($isEdit && !empty($product['slug'])) : ?>
                    <div class="preview-card">
                        <h3>Liên kết</h3>
                        <a href="<?= BASE_URL ?>?act=product-detail&amp;slug=<?= urlencode($product['slug']) ?>" target="_blank" class="action-link" style="width:100%;justify-content:center;display:inline-flex;">
                            Xem trên cửa hàng →
                        </a>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </form>
</main>

<template id="variantTemplate">
    <div class="variant-row section-box" data-variant-row>
        <input type="hidden" data-field="id" value="0">
        <input type="hidden" data-field="image_url" value="">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center gap-2"><span class="variant-number" data-variant-number></span><strong>Phiên bản</strong></div>
            <button class="btn btn-sm btn-outline-danger" type="button" data-remove-variant>Xóa</button>
        </div>
        <div class="variant-row__body">
            <div class="variant-image-picker is-empty" data-variant-image-picker>
                <button type="button" class="variant-image-picker__trigger" data-open-variant-image title="Chọn ảnh phiên bản">
                    <img data-variant-image-preview src="" alt="" hidden>
                    <span data-variant-image-placeholder>+ Ảnh</span>
                </button>
                <input type="file" data-variant-image-file accept="image/*" hidden>
                <div class="variant-image-picker__actions">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-open-variant-image>Chọn ảnh</button>
                    <button type="button" class="btn btn-sm btn-link text-danger px-0" data-clear-variant-image hidden>Xóa</button>
                </div>
            </div>
            <div class="row g-3 flex-grow-1">
                <div class="col-md-3"><label class="form-label">Màu <span class="text-danger">*</span></label><input class="form-control" data-field="color" required placeholder="Titan đen"></div>
                <div class="col-md-2"><label class="form-label">Dung lượng <span class="text-danger">*</span></label><input class="form-control" data-field="storage" required placeholder="256GB"></div>
                <div class="col-md-3"><label class="form-label">Giá bán <span class="text-danger">*</span></label><input class="form-control" type="number" min="0" step="1" data-field="price" required></div>
                <div class="col-md-2"><label class="form-label">Tồn kho <span class="text-danger">*</span></label><input class="form-control" type="number" min="0" step="1" data-field="stock" required value="0"></div>
                <div class="col-md-2"><label class="form-label">SKU</label><input class="form-control" data-field="sku" placeholder="Tự tạo"></div>
            </div>
        </div>
    </div>
</template>

<?php require __DIR__ . '/_variant-image-modal.php'; ?>
<?php require __DIR__ . '/_variant-form-script.php'; ?>
</body>
</html>
