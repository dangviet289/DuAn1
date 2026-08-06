<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - VietPhone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/cart.css?v=20260806">
</head>
<body>
<?php include './views/components/header.php'; ?>

<main class="cart-shell">
    <nav class="page-breadcrumb"><a href="<?= BASE_URL ?>">Trang chủ</a><span>/</span><span>Giỏ hàng</span></nav>
    <div class="cart-title-row">
        <div><span class="eyebrow">Mua sắm</span><h1>Giỏ hàng của bạn</h1></div>
        <?php if ($cartItems) : ?><span><?= count($cartItems) ?> loại sản phẩm</span><?php endif; ?>
    </div>

    <?php if ($checkoutError) : ?><div class="cart-notice error" role="alert"><?= e($checkoutError) ?></div><?php endif; ?>
    <?php if ($checkoutSuccess) : ?><div class="cart-notice success" role="status"><?= e($checkoutSuccess) ?></div><?php endif; ?>

    <?php if (!$cartItems) : ?>
        <section class="empty-cart">
            <div class="empty-cart__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><circle cx="9" cy="20" r="1"></circle><circle cx="19" cy="20" r="1"></circle><path d="M3 4h2l2.4 10.2a2 2 0 0 0 2 1.5h7.8a2 2 0 0 0 2-1.6L21 7H6"></path></svg>
            </div>
            <h2>Giỏ hàng đang trống</h2>
            <p>Khám phá điện thoại, laptop và những ưu đãi mới nhất.</p>
            <a href="<?= BASE_URL ?>?act=products">Khám phá sản phẩm</a>
        </section>
    <?php else : ?>
        <div class="cart-layout">
            <section class="cart-products" aria-label="Sản phẩm trong giỏ">
                <?php foreach ($cartItems as $item) : ?>
                    <article class="cart-item">
                        <a class="cart-item__image" href="<?= BASE_URL ?>?act=product-detail&amp;slug=<?= urlencode($item['slug']) ?>">
                            <img src="<?= e($item['thumbnail']) ?>" alt="<?= e($item['name']) ?>">
                        </a>
                        <div class="cart-item__content">
                            <div class="cart-item__top">
                                <div>
                                    <a class="cart-item__name" href="<?= BASE_URL ?>?act=product-detail&amp;slug=<?= urlencode($item['slug']) ?>"><?= e($item['name']) ?></a>
                                    <?php if ($item['color'] || $item['storage']) : ?>
                                        <p class="cart-item__variant"><?= e(implode(' · ', array_filter([$item['color'], $item['storage']]))) ?></p>
                                    <?php endif; ?>
                                    <?php if ($item['sku']) : ?><span class="cart-item__sku">SKU: <?= e($item['sku']) ?></span><?php endif; ?>
                                    <?php if ((int) $item['stock'] <= 0) : ?><span class="stock-warning">Sản phẩm hiện đã hết hàng</span><?php elseif ((int) $item['quantity'] > (int) $item['stock']) : ?><span class="stock-warning">Chỉ còn <?= (int) $item['stock'] ?> sản phẩm</span><?php endif; ?>
                                </div>
                                <strong class="cart-item__price"><?= formatVnd($item['price']) ?></strong>
                            </div>
                            <div class="cart-item__bottom">
                                <form method="post" action="<?= BASE_URL ?>?act=update-cart" class="quantity-form">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="cart_key" value="<?= e($item['cart_key']) ?>">
                                    <button type="button" data-quantity-change="-1" aria-label="Giảm số lượng">−</button>
                                    <input type="number" name="quantity" min="1" max="<?= max(1, (int) $item['stock']) ?>" value="<?= (int) $item['quantity'] ?>" aria-label="Số lượng">
                                    <button type="button" data-quantity-change="1" aria-label="Tăng số lượng">+</button>
                                    <button class="quantity-form__save" type="submit">Cập nhật</button>
                                </form>
                                <div class="cart-item__line-total">
                                    <span>Thành tiền</span><strong><?= formatVnd($item['price'] * $item['quantity']) ?></strong>
                                </div>
                                <form method="post" action="<?= BASE_URL ?>?act=remove-cart-item" onsubmit="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="cart_key" value="<?= e($item['cart_key']) ?>">
                                    <button class="remove-item" type="submit">Xóa</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
                <a class="continue-link" href="<?= BASE_URL ?>?act=products">← Tiếp tục mua sắm</a>
            </section>

            <aside class="cart-summary">
                <h2>Tóm tắt giỏ hàng</h2>
                <div class="summary-row"><span>Tạm tính</span><strong><?= formatVnd($subTotal) ?></strong></div>
                <div class="summary-row"><span>Phí vận chuyển dự kiến</span><strong><?= $shippingFee > 0 ? formatVnd($shippingFee) : 'Miễn phí' ?></strong></div>
                <?php if ($discount > 0) : ?><div class="summary-row discount"><span>Giảm giá</span><strong>−<?= formatVnd($discount) ?></strong></div><?php endif; ?>

                <div class="coupon-box">
                    <?php if ($appliedCoupon) : ?>
                        <div class="coupon-applied"><span>Đã áp dụng</span><strong><?= e($appliedCoupon['code']) ?></strong></div>
                        <form method="post" action="<?= BASE_URL ?>?act=remove-coupon">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <button type="submit">Bỏ mã</button>
                        </form>
                    <?php else : ?>
                        <form method="post" action="<?= BASE_URL ?>?act=apply-coupon" class="coupon-form">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <label for="coupon_code">Mã giảm giá</label>
                            <div><input id="coupon_code" name="coupon_code" placeholder="Nhập mã ưu đãi"><button type="submit">Áp dụng</button></div>
                        </form>
                    <?php endif; ?>
                </div>

                <div class="summary-total"><span>Tổng dự kiến</span><strong><?= formatVnd($total) ?></strong></div>
                <p class="summary-note">Miễn phí giao hàng tiêu chuẩn cho đơn từ 300.000đ. Địa chỉ nhận hàng được nhập ở bước tiếp theo.</p>
                <?php if ($hasStockIssue) : ?><span class="checkout-button is-disabled">Vui lòng cập nhật tồn kho</span><?php else : ?><a class="checkout-button" href="<?= BASE_URL ?>?act=checkout">Tiến hành thanh toán</a><?php endif; ?>
                <div class="trust-line"><span>✓ Thanh toán an toàn</span><span>✓ Đổi trả 30 ngày</span></div>
            </aside>
        </div>
    <?php endif; ?>
</main>

<?php include './views/components/footer.php'; ?>
<script>
document.querySelectorAll('[data-quantity-change]').forEach(function (button) {
    button.addEventListener('click', function () {
        const form = button.closest('.quantity-form');
        const input = form.querySelector('input[name="quantity"]');
        const next = Number(input.value || 1) + Number(button.dataset.quantityChange);
        input.value = Math.min(Number(input.max || 999), Math.max(1, next));
    });
});
</script>
</body>
</html>
