<?php
$statusSteps = ['pending', 'confirmed', 'shipping', 'completed'];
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
<<<<<<< HEAD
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
=======
                    <div class="order-product">
                        <a href="<?= !empty($item['slug']) ? BASE_URL . '?act=product-detail&amp;slug=' . urlencode($item['slug']) : '#' ?>"><img src="<?= e(image_url($item['thumbnail'] ?? '')) ?>" alt=""></a>
                        <div><strong><?= e($item['product_name'] ?? 'Sản phẩm') ?></strong><span><?= e(implode(' · ', array_filter([$item['color'] ?? '', $item['storage'] ?? '']))) ?> · x<?= (int) ($item['quantity'] ?? 1) ?></span></div>
>>>>>>> 7cc691c (update staff)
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
            <a class="back-orders" href="<?= BASE_URL ?>?act=my-orders">← Quay lại danh sách đơn</a>
        </aside>
    </div>
</main>
<?php include PATH_ROOT . 'views/components/footer.php'; ?>
</body>
</html>
