<?php
$statusFilters = [
    '' => 'Tất cả', 'pending' => 'Chờ xác nhận', 'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao', 'delivered' => 'Đã giao hàng', 'completed' => 'Hoàn thành', 'cancelled' => 'Đã hủy',
];
$activeStatus = (string) ($_GET['status'] ?? '');
$pageTitle = 'Đơn hàng của tôi - VietPhone';
$pageCss = ['orders.css'];
storefrontComponent('storefront-head', compact('pageTitle', 'pageCss'));
include PATH_ROOT . 'views/components/header.php';
?>

<main class="orders-shell storefront-page">
    <nav class="page-breadcrumb"><a href="<?= BASE_URL ?>">Trang chủ</a><span>/</span><span>Đơn hàng của tôi</span></nav>
    <div class="orders-heading">
        <div><span class="eyebrow">Tài khoản</span><h1>Đơn hàng của tôi</h1><p>Theo dõi trạng thái và xem lại các sản phẩm đã mua.</p></div>
        <a href="<?= BASE_URL ?>?act=products">Tiếp tục mua sắm</a>
    </div>

    <?php $orderFlash = $orderFlash ?? null; if ($orderFlash) : storefrontComponent('storefront-alert', ['alertType' => $orderFlash['type'], 'alertMessage' => $orderFlash['message']]); endif; ?>

    <nav class="order-filters" aria-label="Lọc đơn hàng">
        <?php foreach ($statusFilters as $filterValue => $filterLabel) : ?>
            <a class="<?= $activeStatus === $filterValue ? 'is-active' : '' ?>" href="<?= BASE_URL ?>?act=my-orders<?= $filterValue !== '' ? '&amp;status=' . urlencode($filterValue) : '' ?>"><?= e($filterLabel) ?></a>
        <?php endforeach; ?>
    </nav>

    <?php $orders = $orders ?? []; if (!$orders) : ?>
        <section class="storefront-empty">
            <div class="storefront-empty__icon" aria-hidden="true">📦</div>
            <h2>Chưa có đơn hàng phù hợp</h2>
            <p>Các đơn hàng bạn đặt sẽ được hiển thị và cập nhật trạng thái tại đây.</p>
            <a class="btn-brand" href="<?= BASE_URL ?>?act=products">Mua sắm ngay</a>
        </section>
    <?php else : ?>
        <div class="order-list">
            <?php foreach ($orders as $order) : ?>
                <article class="order-card">
                    <header class="order-card__head">
                        <div><strong>Đơn hàng #<?= (int) $order['id'] ?></strong><span>Đặt lúc <?= e(formatDateTimeVi($order['created_at'] ?? '')) ?></span></div>
                        <span class="status status--<?= e($order['status'] ?? 'pending') ?>"><?= e(orderStatusLabel($order['status'] ?? 'pending')) ?></span>
                    </header>
                    <div class="order-card__body">
                        <div class="order-products">
                            <?php foreach (array_slice($order['items'], 0, 3) as $item) : ?>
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
                            <?php if (count($order['items']) > 3) : ?><span class="more-products">Và <?= count($order['items']) - 3 ?> sản phẩm khác</span><?php endif; ?>
                        </div>
                        <div class="order-card__summary">
                            <span><?= e(paymentMethodLabel($order['payment_method'] ?? 'cod')) ?></span>
                            <small><?= e(paymentStatusLabel($order['payment_status'] ?? 'unpaid')) ?></small>
                            <p>Tổng thanh toán <strong><?= formatVnd($order['total_price'] ?? 0) ?></strong></p>
                            <div class="order-actions">
                                <a href="<?= BASE_URL ?>?act=order-detail&amp;id=<?= (int) $order['id'] ?>">Xem chi tiết</a>
                                <?php if (($order['status'] ?? '') === 'pending') : ?>
                                    <form method="post" action="<?= BASE_URL ?>?act=cancel-order" onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng này?')">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                        <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                                        <button type="submit">Hủy đơn</button>
                                    </form>
                                <?php endif; ?>
                                <?php if (in_array(($order['status'] ?? ''), ['shipping', 'delivered'], true)) : ?>
                                    <form method="post" action="<?= BASE_URL ?>?act=confirm-delivery" onsubmit="return confirm('Xác nhận bạn đã nhận được hàng?')">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                        <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                                        <button type="submit" style="background:#16a34a;color:#fff;border:none;padding:6px 12px;border-radius:6px;font-weight:600;cursor:pointer;">✓ Xác nhận đã nhận hàng</button>
                                    </form>
                                <?php endif; ?>
                                <?php if (($order['status'] ?? '') === 'completed') : ?>
                                    <a class="btn-review" href="<?= BASE_URL ?>?act=review-form&amp;id=<?= (int) $order['id'] ?>">★ Đánh giá</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include PATH_ROOT . 'views/components/footer.php'; ?>
</body>
</html>
