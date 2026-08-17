<?php
$statusSteps = ['pending', 'confirmed', 'shipping', 'delivered', 'completed'];
$currentStep = array_search($order['status'] ?? 'pending', $statusSteps, true);
$currentStep = $currentStep === false ? -1 : $currentStep;
// Defensive defaults
$order = $order ?? [];
$pageTitle = 'Đơn hàng #' . ((int) ($order['id'] ?? 0)) . ' - VietPhone';
$pageCss = ['orders.css'];
storefrontComponent('storefront-head', compact('pageTitle', 'pageCss'));
include PATH_ROOT . 'views/components/header.php';
?>
<main class="orders-shell order-detail-shell storefront-page">
    <nav class="page-breadcrumb"><a href="<?= BASE_URL ?>">Trang chủ</a><span>/</span><a href="<?= BASE_URL ?>?act=my-orders">Đơn hàng</a><span>/</span><span>#<?= (int) $order['id'] ?></span></nav>
    <div class="orders-heading"><div><span class="eyebrow">Chi tiết đơn hàng</span><h1>Đơn hàng #<?= (int) $order['id'] ?></h1><p>Đặt lúc <?= e(formatDateTimeVi($order['created_at'] ?? '')) ?></p></div><span class="status status--<?= e($order['status'] ?? 'pending') ?>"><?= e(orderStatusLabel($order['status'] ?? 'pending')) ?></span></div>

    <?php if (($order['status'] ?? '') !== 'cancelled') : ?>
        <section class="tracking-card">
            <?php foreach ($statusSteps as $index => $step) : ?><div class="tracking-step <?= $index <= $currentStep ? 'is-done' : '' ?>"><span><?= $index < $currentStep ? '✓' : $index + 1 ?></span><strong><?= e(orderStatusLabel($step)) ?></strong></div><?php endforeach; ?>
        </section>
    <?php else : storefrontComponent('storefront-alert', ['alertType' => 'error', 'alertMessage' => 'Đơn hàng này đã được hủy.']); endif; ?>

    <div class="detail-layout">
        <section class="detail-card">
            <h2>Sản phẩm</h2>
            <div class="order-products detail-products">
                <?php foreach ($order['items'] as $item) : ?>
                    <div class="summary-product order-product">
                        <img class="product-thumb" src="<?= e(normalizeProductImageUrl($item['thumbnail'] ?? '')) ?>" alt="<?= e($item['product_name'] ?? 'Sản phẩm') ?>">
                        <div>
                            <strong>
                                <?php if (!empty($item['slug'])) : ?>
                                    <a href="<?= BASE_URL ?>?act=product-detail&amp;slug=<?= urlencode($item['slug']) ?>"><?= e($item['product_name'] ?? 'Sản phẩm') ?></a>
                                <?php else : ?>
                                    <?= e($item['product_name'] ?? 'Sản phẩm') ?>
                                <?php endif; ?>
                            </strong>
                            <span><?= e(implode(' · ', array_filter([$item['color'] ?? '', $item['storage'] ?? '']))) ?> · x<?= (int) ($item['quantity'] ?? 1) ?></span>
                        </div>
                        <b><?= formatVnd(((float) ($item['price'] ?? 0)) * ((int) ($item['quantity'] ?? 1))) ?></b>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="detail-totals"><p><span>Tạm tính</span><strong><?= formatVnd($order['sub_total'] ?? 0) ?></strong></p><p><span>Phí vận chuyển</span><strong><?= (float) ($order['shipping_fee'] ?? 0) > 0 ? formatVnd($order['shipping_fee']) : 'Miễn phí' ?></strong></p><?php if ((float) ($order['discount'] ?? 0) > 0) : ?><p class="discount"><span>Giảm giá</span><strong>−<?= formatVnd($order['discount']) ?></strong></p><?php endif; ?><p class="grand-total"><span>Tổng thanh toán</span><strong><?= formatVnd($order['total_price'] ?? 0) ?></strong></p></div>
        </section>
        <aside class="detail-side">
            <section class="detail-card"><h2>Thông tin nhận hàng</h2><dl><dt>Người nhận</dt><dd><?= e($order['receiver_name'] ?? '') ?></dd><dt>Số điện thoại</dt><dd><?= e($order['phone'] ?? '') ?></dd><dt>Địa chỉ</dt><dd><?= e($order['address'] ?? '') ?></dd><dt>Ghi chú</dt><dd><?= e($order['note'] ?: 'Không có') ?></dd></dl></section>
            <section class="detail-card"><h2>Thanh toán</h2><dl><dt>Phương thức</dt><dd><?= e(paymentMethodLabel($order['payment_method'] ?? 'cod')) ?></dd><dt>Trạng thái</dt><dd><?= e(paymentStatusLabel($order['payment_status'] ?? 'unpaid')) ?></dd></dl></section>
            <?php if (($order['status'] ?? '') === 'pending') : ?><form method="post" action="<?= BASE_URL ?>?act=cancel-order" onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng này?')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>"><button class="cancel-order-button" type="submit">Hủy đơn hàng</button></form><?php endif; ?>
            <?php if (in_array(($order['status'] ?? ''), ['shipping', 'delivered'], true)) : ?>
                <form method="post" action="<?= BASE_URL ?>?act=confirm-delivery" onsubmit="return confirm('Xác nhận bạn đã nhận được hàng?')">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                    <button class="confirm-delivery-button" type="submit" style="width:100%;padding:12px;background:#16a34a;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;margin-bottom:12px;display:flex;align-items:center;justify-content:center;gap:6px;">✓ Xác nhận đã nhận hàng thành công</button>
                </form>
            <?php endif; ?>
            <?php if (($order['status'] ?? '') === 'completed') : ?>
                <a class="review-order-button" href="<?= BASE_URL ?>?act=review-form&amp;id=<?= (int) $order['id'] ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="16" height="16"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    Đánh giá đơn hàng
                </a>
            <?php endif; ?>
            <a class="back-orders" href="<?= BASE_URL ?>?act=my-orders">← Quay lại danh sách đơn</a>
        </aside>
    </div>
</main>
<?php include PATH_ROOT . 'views/components/footer.php'; ?>
</body>
</html>
