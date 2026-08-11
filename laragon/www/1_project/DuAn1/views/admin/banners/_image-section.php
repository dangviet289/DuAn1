<?php
$currentImage = (string) ($currentImage ?? '');
$bannerImages = $bannerImages ?? getBannerImageLibrary();
?>
<section class="form-section">
    <div class="form-section__head">
        <div>
            <h2>Hình ảnh banner</h2>
            <p>Chọn từ thư viện <code>uploads/imageBanner</code> hoặc tải ảnh mới lên.</p>
        </div>
    </div>

    <input type="hidden" name="image" id="imageUrl" value="<?= e($currentImage) ?>">

    <div class="image-picker-tabs">
        <button type="button" class="image-picker-tab active" data-banner-tab="library">Thư viện ảnh</button>
        <button type="button" class="image-picker-tab" data-banner-tab="upload">Tải ảnh lên</button>
        <button type="button" class="image-picker-tab" data-banner-tab="url">Nhập URL</button>
    </div>

    <div class="image-picker-panel active" data-banner-panel="library">
        <?php if (!empty($bannerImages)) : ?>
            <div class="image-library image-library--banner" id="bannerImageLibrary">
                <?php foreach ($bannerImages as $image) : ?>
                    <button type="button"
                        class="image-library-item<?= $currentImage === $image['url'] ? ' is-selected' : '' ?>"
                        data-banner-image-url="<?= e($image['url']) ?>"
                        title="<?= e($image['name']) ?>">
                        <img src="<?= e($image['url']) ?>" alt="">
                        <span><?= e($image['name']) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="text-muted mb-0">
                Chưa có ảnh trong thư mục <strong>uploads/imageBanner</strong>.
                Bạn có thể copy ảnh banner vào thư mục đó hoặc dùng tab «Tải ảnh lên».
            </p>
        <?php endif; ?>
    </div>

    <div class="image-picker-panel" data-banner-panel="upload">
        <div class="upload-drop">
            <label class="form-label" for="bannerImageFile">Chọn file ảnh banner</label>
            <input class="form-control" type="file" id="bannerImageFile" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif">
            <small>JPG, PNG, WEBP. Ảnh sẽ lưu vào uploads/banners/.</small>
        </div>
    </div>

    <div class="image-picker-panel" data-banner-panel="url">
        <label class="form-label" for="imageUrlManual">URL ảnh banner</label>
        <input type="text" id="imageUrlManual" class="form-control" value="<?= e($currentImage) ?>" placeholder="<?= e(BASE_URL) ?>uploads/imageBanner/ten-anh.jpg">
        <small class="text-muted d-block mt-2">Dán link ảnh đầy đủ (http/https) hoặc đường dẫn uploads trên site.</small>
    </div>
</section>
