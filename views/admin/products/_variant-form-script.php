<script>
(function () {
    const thumbnailUrlInput = document.getElementById('thumbnailUrl');
    const previewImage = document.getElementById('previewImage');
    const previewImageWrap = document.getElementById('previewImageWrap');
    const previewPlaceholder = document.getElementById('previewPlaceholder');
    const previewName = document.getElementById('previewName');
    const previewVariants = document.getElementById('previewVariants');
    const previewStock = document.getElementById('previewStock');
    const nameInput = document.getElementById('name');
    const rows = document.getElementById('variantRows');
    const template = document.getElementById('variantTemplate');
    const variantImageModal = document.getElementById('variantImageModal');
    const variantModalUpload = document.getElementById('variantModalUpload');
    let activeVariantRow = null;

    function setPreviewImage(url) {
        if (!url) return;
        thumbnailUrlInput.value = url;
        previewImage.src = url;
        previewImage.hidden = false;
        previewImageWrap.classList.remove('is-empty');
        if (previewPlaceholder) previewPlaceholder.hidden = true;
        document.querySelectorAll('#imageLibrary .image-library-item').forEach(function (btn) {
            btn.classList.toggle('is-selected', btn.dataset.imageUrl === url);
        });
    }

    function setVariantRowImage(row, url, file) {
        const picker = row.querySelector('[data-variant-image-picker]');
        const urlInput = row.querySelector('[data-field="image_url"]');
        const preview = row.querySelector('[data-variant-image-preview]');
        const placeholder = row.querySelector('[data-variant-image-placeholder]');
        const clearButton = row.querySelector('[data-clear-variant-image]');
        const fileInput = row.querySelector('[data-variant-image-file]');

        if (fileInput) {
            if (file) {
                const transfer = new DataTransfer();
                transfer.items.add(file);
                fileInput.files = transfer.files;
                urlInput.value = '';
                preview.src = URL.createObjectURL(file);
                preview.hidden = false;
                if (placeholder) placeholder.hidden = true;
                picker.classList.remove('is-empty');
                if (clearButton) clearButton.hidden = false;
                return;
            }
            fileInput.value = '';
        }

        urlInput.value = url || '';
        if (url) {
            preview.src = url;
            preview.hidden = false;
            if (placeholder) placeholder.hidden = true;
            picker.classList.remove('is-empty');
            if (clearButton) clearButton.hidden = false;
        } else {
            preview.src = '';
            preview.hidden = true;
            if (placeholder) placeholder.hidden = false;
            picker.classList.add('is-empty');
            if (clearButton) clearButton.hidden = true;
        }
    }

    function openVariantImageModal(row) {
        activeVariantRow = row;
        variantImageModal.hidden = false;
        document.body.classList.add('variant-image-modal-open');
        if (variantModalUpload) variantModalUpload.value = '';
        const currentUrl = row.querySelector('[data-field="image_url"]')?.value || '';
        document.querySelectorAll('#variantImageLibrary .image-library-item').forEach(function (btn) {
            btn.classList.toggle('is-selected', btn.dataset.variantImageUrl === currentUrl);
        });
    }

    function closeVariantImageModal() {
        variantImageModal.hidden = true;
        document.body.classList.remove('variant-image-modal-open');
        activeVariantRow = null;
        if (variantModalUpload) variantModalUpload.value = '';
    }

    document.querySelectorAll('.image-picker-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.image-picker-tab').forEach(function (item) { item.classList.remove('active'); });
            document.querySelectorAll('.image-picker-panel').forEach(function (panel) { panel.classList.remove('active'); });
            tab.classList.add('active');
            document.querySelector('[data-panel="' + tab.dataset.tab + '"]').classList.add('active');
        });
    });

    document.querySelectorAll('#imageLibrary .image-library-item').forEach(function (btn) {
        btn.addEventListener('click', function () {
            setPreviewImage(btn.dataset.imageUrl || '');
        });
    });

    document.getElementById('thumbnail')?.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            thumbnailUrlInput.value = '';
            document.querySelectorAll('#imageLibrary .image-library-item').forEach(function (btn) { btn.classList.remove('is-selected'); });
            previewImage.src = URL.createObjectURL(this.files[0]);
            previewImage.hidden = false;
            previewImageWrap.classList.remove('is-empty');
            if (previewPlaceholder) previewPlaceholder.hidden = true;
        }
    });

    function updatePreviewStats() {
        const variantRows = rows.querySelectorAll('[data-variant-row]');
        previewVariants.textContent = variantRows.length;
        let stock = 0;
        variantRows.forEach(function (row) {
            stock += parseInt(row.querySelector('[data-field="stock"]')?.value || '0', 10) || 0;
        });
        previewStock.textContent = stock;
    }

    function renumber() {
        const allRows = rows.querySelectorAll('[data-variant-row]');
        allRows.forEach(function (row, index) {
            row.querySelector('[data-variant-number]').textContent = index + 1;
            row.querySelectorAll('[data-field]').forEach(function (input) {
                input.name = 'variants[' + index + '][' + input.dataset.field + ']';
            });
            const fileInput = row.querySelector('[data-variant-image-file]');
            if (fileInput) {
                fileInput.name = 'variants[' + index + '][image]';
            }
            row.querySelector('[data-remove-variant]').disabled = allRows.length === 1;
        });
        updatePreviewStats();
    }

    nameInput?.addEventListener('input', function () {
        previewName.textContent = this.value.trim() || '—';
    });

    rows.addEventListener('input', function (event) {
        if (event.target.matches('[data-field="stock"]')) updatePreviewStats();
    });

    rows.addEventListener('click', function (event) {
        const openButton = event.target.closest('[data-open-variant-image]');
        if (openButton) {
            openVariantImageModal(openButton.closest('[data-variant-row]'));
            return;
        }

        const clearButton = event.target.closest('[data-clear-variant-image]');
        if (clearButton) {
            setVariantRowImage(clearButton.closest('[data-variant-row]'), '', null);
            return;
        }

        const removeButton = event.target.closest('[data-remove-variant]');
        if (!removeButton) return;
        if (rows.querySelectorAll('[data-variant-row]').length <= 1) return;
        removeButton.closest('[data-variant-row]').remove();
        renumber();
    });

    document.getElementById('addVariant').addEventListener('click', function () {
        rows.appendChild(template.content.cloneNode(true));
        renumber();
    });

    document.querySelectorAll('[data-close-variant-image-modal]').forEach(function (button) {
        button.addEventListener('click', closeVariantImageModal);
    });

    document.querySelectorAll('#variantImageLibrary .image-library-item').forEach(function (button) {
        button.addEventListener('click', function () {
            if (!activeVariantRow) return;
            setVariantRowImage(activeVariantRow, button.dataset.variantImageUrl || '', null);
            closeVariantImageModal();
        });
    });

    variantModalUpload?.addEventListener('change', function () {
        if (!activeVariantRow || !this.files || !this.files[0]) return;
        setVariantRowImage(activeVariantRow, '', this.files[0]);
        closeVariantImageModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !variantImageModal.hidden) {
            closeVariantImageModal();
        }
    });

    renumber();
})();
</script>
