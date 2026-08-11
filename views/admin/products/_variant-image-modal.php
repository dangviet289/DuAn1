<div class="variant-image-modal" id="variantImageModal" hidden>
    <div class="variant-image-modal__backdrop" data-close-variant-image-modal></div>
    <div class="variant-image-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="variantImageModalTitle">
        <div class="variant-image-modal__head">
            <h3 id="variantImageModalTitle">Chọn ảnh phiên bản</h3>
            <button type="button" class="variant-image-modal__close" data-close-variant-image-modal aria-label="Đóng">&times;</button>
        </div>
        <p class="variant-image-modal__hint">Chọn từ thư viện hoặc tải ảnh mới cho phiên bản đang chỉnh.</p>
        <?php if (!empty($productImages)) : ?>
            <div class="image-library variant-image-modal__library" id="variantImageLibrary">
                <?php foreach ($productImages as $image) : ?>
                    <button type="button"
                        class="image-library-item"
                        data-variant-image-url="<?= e($image['url']) ?>"
                        title="<?= e($image['name']) ?>">
                        <img src="<?= e($image['url']) ?>" alt="">
                        <span><?= e($image['name']) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="text-muted">Chưa có ảnh trong thư viện imageSanPham.</p>
        <?php endif; ?>
        <div class="upload-drop mt-3">
            <label class="form-label" for="variantModalUpload">Tải ảnh mới</label>
            <input class="form-control" type="file" id="variantModalUpload" accept="image/*">
            <small>JPG, PNG, WEBP. Ảnh sẽ gắn vào phiên bản đang chọn.</small>
        </div>
    </div>
</div>
