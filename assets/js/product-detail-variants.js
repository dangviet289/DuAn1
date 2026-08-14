(function () {
    const config = window.VietPhoneProductDetail;
    if (!config) {
        return;
    }

    const variants = Array.isArray(config.variants) ? config.variants : [];
    const defaultGalleryImage = config.defaultGalleryImage || '';
    const formatter = new Intl.NumberFormat('vi-VN');
    let selectedColor = config.initialColor || '';
    let selectedStorage = config.initialStorage || '';
    let lastInteraction = 'init';

    function findVariant(color, storage) {
        return variants.find(function (variant) {
            return variant.color === color && variant.storage === storage;
        }) || null;
    }

    function variantsForColor(color) {
        return variants.filter(function (variant) {
            return variant.color === color;
        });
    }

    function variantsForStorage(storage) {
        return variants.filter(function (variant) {
            return variant.storage === storage;
        });
    }

    function sameImageUrl(left, right) {
        if (!left || !right) {
            return false;
        }
        if (left === right) {
            return true;
        }
        try {
            return decodeURI(left) === decodeURI(right);
        } catch (error) {
            return false;
        }
    }

    function resolveVariantImage(variant) {
        if (!variant) {
            return defaultGalleryImage || '';
        }
        return variant.image_url || variant.display_image || defaultGalleryImage || '';
    }

    function setMainProductImage(imageUrl) {
        if (!imageUrl) {
            return;
        }

        const mainImage = document.getElementById('mainProductImage');
        if (!mainImage) {
            return;
        }

        if (!sameImageUrl(mainImage.src, imageUrl)) {
            mainImage.src = imageUrl;
        }

        let matchedThumb = false;
        document.querySelectorAll('.gallery-thumb').forEach(function (item) {
            const isMatch = sameImageUrl(item.dataset.image, imageUrl);
            item.classList.toggle('is-active', isMatch);
            if (isMatch) {
                matchedThumb = true;
            }
        });

        if (!matchedThumb) {
            document.querySelectorAll('.gallery-thumb').forEach(function (item) {
                item.classList.remove('is-active');
            });
        }
    }

    function resolveVariantSelection() {
        let variant = findVariant(selectedColor, selectedStorage);
        if (variant) {
            return variant;
        }

        if (lastInteraction === 'color') {
            const forColor = variantsForColor(selectedColor);
            if (forColor.length) {
                variant = forColor.find(function (item) { return Number(item.stock) > 0; }) || forColor[0];
                selectedStorage = variant.storage;
                return variant;
            }
        }

        const forStorage = variantsForStorage(selectedStorage);
        if (forStorage.length) {
            variant = forStorage.find(function (item) { return Number(item.stock) > 0; }) || forStorage[0];
            selectedColor = variant.color;
            return variant;
        }

        const forColor = variantsForColor(selectedColor);
        if (forColor.length) {
            variant = forColor.find(function (item) { return Number(item.stock) > 0; }) || forColor[0];
            selectedStorage = variant.storage;
            return variant;
        }

        return null;
    }

    function updateSelection() {
        const variant = resolveVariantSelection();

        document.querySelectorAll('[data-storage]').forEach(function (button) {
            const hasVariant = variantsForStorage(button.dataset.storage).length > 0;
            button.disabled = !hasVariant;
            button.classList.toggle('is-active', button.dataset.storage === selectedStorage && hasVariant);
        });

        document.querySelectorAll('[data-color]').forEach(function (button) {
            const color = button.dataset.color;
            const exactVariant = findVariant(color, selectedStorage);
            const priceEl = button.querySelector('.color-option__price');

            if (exactVariant) {
                if (priceEl) {
                    priceEl.textContent = formatter.format(Number(exactVariant.price)) + 'đ';
                }

                const displayImage = resolveVariantImage(exactVariant);
                if (displayImage) {
                    button.dataset.image = displayImage;
                    const thumb = button.querySelector('.color-option__thumb img');
                    if (thumb && !sameImageUrl(thumb.src, displayImage)) {
                        thumb.src = displayImage;
                    }
                }

                button.disabled = false;
            } else {
                if (priceEl) {
                    priceEl.textContent = 'Không có phiên bản';
                }
                button.disabled = true;
            }

            button.classList.toggle('is-active', color === selectedColor && !!exactVariant);
        });

        if (!variant) {
            return;
        }

        const stock = Number(variant.stock || 0);
        const variantIdInput = document.getElementById('variantId');
        const displayPrice = document.getElementById('displayPrice');
        const variantSku = document.getElementById('variantSku');
        const quantityInput = document.getElementById('quantity');
        const availability = document.getElementById('availability');
        const addToCartButton = document.getElementById('addToCartButton');

        if (variantIdInput) {
            variantIdInput.value = variant.id;
        }
        if (displayPrice) {
            displayPrice.textContent = formatter.format(Number(variant.price)) + 'đ';
        }
        if (variantSku) {
            variantSku.textContent = 'SKU: ' + (variant.sku || 'Đang cập nhật');
        }

        setMainProductImage(resolveVariantImage(variant));

        if (quantityInput) {
            quantityInput.max = Math.max(1, stock);
            if (Number(quantityInput.value) > stock && stock > 0) {
                quantityInput.value = stock;
            }
        }

        if (availability) {
            availability.classList.toggle('is-empty', stock <= 0);
            availability.innerHTML = '<span>' + (stock > 0 ? '✓' : '!') + '</span><span>' + (stock > 0 ? 'Phiên bản này còn ' + stock + ' sản phẩm' : 'Phiên bản này đang tạm hết hàng') + '</span>';
        }

        if (addToCartButton) {
            addToCartButton.disabled = stock <= 0;
        }
    }

    document.querySelectorAll('.gallery-thumb').forEach(function (button) {
        button.addEventListener('click', function () {
            document.querySelectorAll('.gallery-thumb').forEach(function (item) {
                item.classList.remove('is-active');
            });
            button.classList.add('is-active');
            setMainProductImage(button.dataset.image || '');
        });
    });

    document.querySelectorAll('[data-color]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (button.disabled) {
                return;
            }

            selectedColor = button.dataset.color;
            lastInteraction = 'color';
            if (button.dataset.image) {
                setMainProductImage(button.dataset.image);
            }
            updateSelection();
        });
    });

    document.querySelectorAll('[data-storage]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (button.disabled) {
                return;
            }

            selectedStorage = button.dataset.storage;
            lastInteraction = 'storage';
            updateSelection();
        });
    });

    const decreaseQty = document.getElementById('decreaseQty');
    const increaseQty = document.getElementById('increaseQty');
    const quantityInput = document.getElementById('quantity');

    if (decreaseQty && quantityInput) {
        decreaseQty.addEventListener('click', function () {
            quantityInput.value = Math.max(1, Number(quantityInput.value || 1) - 1);
        });
    }

    if (increaseQty && quantityInput) {
        increaseQty.addEventListener('click', function () {
            quantityInput.value = Math.min(Number(quantityInput.max || 1), Number(quantityInput.value || 1) + 1);
        });
    }

    if (variants.length) {
        updateSelection();
    }
})();
