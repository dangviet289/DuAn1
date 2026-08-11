<?php
$variantImageUrl = (string) ($variant['image_url'] ?? '');
?>
<div class="variant-row section-box" data-variant-row>
    <input type="hidden" data-field="id" name="variants[<?= $index ?>][id]" value="<?= (int) ($variant['id'] ?? 0) ?>">
    <input type="hidden" data-field="image_url" name="variants[<?= $index ?>][image_url]" value="<?= e($variantImageUrl) ?>">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="variant-number" data-variant-number><?= $index + 1 ?></span>
            <strong>Phiên bản</strong>
        </div>
        <button class="btn btn-sm btn-outline-danger" type="button" data-remove-variant>Xóa</button>
    </div>
    <div class="variant-row__body">
        <div class="variant-image-picker<?= $variantImageUrl === '' ? ' is-empty' : '' ?>" data-variant-image-picker>
            <button type="button" class="variant-image-picker__trigger" data-open-variant-image title="Chọn ảnh phiên bản">
                <img data-variant-image-preview src="<?= e($variantImageUrl) ?>" alt=""<?= $variantImageUrl === '' ? ' hidden' : '' ?>>
                <span data-variant-image-placeholder<?= $variantImageUrl !== '' ? ' hidden' : '' ?>>+ Ảnh</span>
            </button>
            <input type="file" data-variant-image-file name="variants[<?= $index ?>][image]" accept="image/*" hidden>
            <div class="variant-image-picker__actions">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-open-variant-image>Chọn ảnh</button>
                <button type="button" class="btn btn-sm btn-link text-danger px-0" data-clear-variant-image<?= $variantImageUrl === '' ? ' hidden' : '' ?>>Xóa</button>
            </div>
        </div>
        <div class="row g-3 flex-grow-1">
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
                <input class="form-control" type="number" min="0" step="1" data-field="price" name="variants[<?= $index ?>][price]" required value="<?= e($variant['price'] ?? '') ?>">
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
</div>
