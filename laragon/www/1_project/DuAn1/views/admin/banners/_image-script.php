<?php
$fallbackImage = (string) ($fallbackImage ?? '');
?>
<script>
(function () {
    const bannerForm = document.getElementById('bannerForm');
    const imageUrl = document.getElementById('imageUrl');
    const imageUrlManual = document.getElementById('imageUrlManual');
    const imageFile = document.getElementById('bannerImageFile');
    const previewImage = document.getElementById('previewImage');
    const titleInput = document.getElementById('title');
    const activeInput = document.getElementById('is_active');
    const previewTitle = document.getElementById('previewTitle');
    const previewStatus = document.getElementById('previewStatus');

    function updatePreview(url) {
        if (!previewImage) return;
        const value = (url || '').trim();
        if (!value) {
            previewImage.hidden = true;
            previewImage.removeAttribute('src');
            return;
        }
        previewImage.src = value;
        previewImage.hidden = false;
    }

    function setImageValue(url) {
        const value = (url || '').trim();
        if (imageUrl) imageUrl.value = value;
        if (imageUrlManual) imageUrlManual.value = value;
        updatePreview(value);
    }

    function selectLibraryImage(url) {
        setImageValue(url);
        document.querySelectorAll('[data-banner-image-url]').forEach(function (btn) {
            btn.classList.toggle('is-selected', btn.dataset.bannerImageUrl === url);
        });
        if (imageFile) imageFile.value = '';
    }

    document.querySelectorAll('[data-banner-tab]').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('[data-banner-tab]').forEach(function (item) {
                item.classList.remove('active');
            });
            document.querySelectorAll('[data-banner-panel]').forEach(function (panel) {
                panel.classList.remove('active');
            });
            tab.classList.add('active');
            document.querySelector('[data-banner-panel="' + tab.dataset.bannerTab + '"]').classList.add('active');
        });
    });

    document.querySelectorAll('[data-banner-image-url]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            selectLibraryImage(btn.dataset.bannerImageUrl || '');
        });
    });

    imageUrlManual?.addEventListener('input', function () {
        document.querySelectorAll('[data-banner-image-url]').forEach(function (btn) {
            btn.classList.remove('is-selected');
        });
        if (imageFile) imageFile.value = '';
        setImageValue(this.value);
    });

    imageFile?.addEventListener('change', function () {
        if (!this.files || !this.files[0]) return;
        document.querySelectorAll('[data-banner-image-url]').forEach(function (btn) {
            btn.classList.remove('is-selected');
        });
        if (imageUrl) imageUrl.value = '';
        if (imageUrlManual) imageUrlManual.value = '';
        updatePreview(URL.createObjectURL(this.files[0]));
    });

    titleInput?.addEventListener('input', function () {
        if (previewTitle) previewTitle.textContent = this.value.trim() || '—';
    });

    activeInput?.addEventListener('change', function () {
        if (previewStatus) previewStatus.textContent = this.checked ? 'Đang hiển thị' : 'Ẩn';
    });

    bannerForm?.addEventListener('submit', function (event) {
        const hasFile = imageFile && imageFile.files && imageFile.files.length > 0;
        const hasImageUrl = imageUrl && imageUrl.value.trim() !== '';
        if (!hasFile && !hasImageUrl) {
            event.preventDefault();
            alert('Vui lòng chọn ảnh từ thư viện, tải file lên hoặc nhập URL ảnh banner.');
        }
    });

    if (imageUrl?.value.trim()) {
        updatePreview(imageUrl.value.trim());
    } else if (<?= json_encode($fallbackImage, JSON_UNESCAPED_UNICODE) ?>) {
        updatePreview(<?= json_encode($fallbackImage, JSON_UNESCAPED_UNICODE) ?>);
    }
})();
</script>
