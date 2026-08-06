<?php
$statusFilters = [
    '' => 'Tất cả', 'pending' => 'Chờ xác nhận', 'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao', 'completed' => 'Đã giao', 'cancelled' => 'Đã hủy',
];
$activeStatus = (string) ($_GET['status'] ?? '');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng của tôi - VietPhone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/orders.css?v=20260806">
</head>
<body>
<?php include './views/components/header.php'; ?>

<main class="orders-shell">
    <nav class="page-breadcrumb"><a href="<?= BASE_URL ?>">Trang chủ</a><span>/</span><span>Đơn hàng của tôi</span></nav>
    <div class="orders-heading"><div><span class="eyebrow">Tài khoản</span><h1>Đơn hàng của tôi</h1><p>Theo dõi trạng thái và xem lại các sản phẩm đã mua.</p></div><a href="<?= BASE_URL ?>?act=products">Tiếp tục mua sắm</a></div>

    <?php if ($orderFlash) : ?><div class="orders-notice <?= e($orderFlash['type']) ?>" role="status"><?= e($orderFlash['message']) ?></div><?php endif; ?>

    <nav class="order-filters" aria-label="Lọc đơn hàng">
        <?php foreach ($statusFilters as $filterValue => $filterLabel) : ?>
            <a class="<?= $activeStatus === $filterValue ? 'is-active' : '' ?>" href="<?= BASE_URL ?>?act=my-orders<?= $filterValue !== '' ? '&amp;status=' . urlencode($filterValue) : '' ?>"><?= e($filterLabel) ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if (!$orders) : ?>
        <section class="orders-empty">
            <div>📦</div><h2>Không có đơn hàng phù hợp</h2><p>Các đơn hàng bạn đặt sẽ được hiển thị và cập nhật tại đây.</p><a href="<?= BASE_URL ?>?act=products">Mua sắm ngay</a>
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
                                <div class="order-product">
                                    <a href="<?= !empty($item['slug']) ? BASE_URL . '?act=product-detail&amp;slug=' . urlencode($item['slug']) : '#' ?>"><img src="<?= e($item['thumbnail'] ?? '') ?>" alt=""></a>
                                    <div><strong><?= e($item['product_name'] ?? 'Sản phẩm') ?></strong><span><?= e(implode(' · ', array_filter([$item['color'] ?? '', $item['storage'] ?? '']))) ?> · x<?= (int) ($item['quantity'] ?? 1) ?></span></div>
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
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include './views/components/footer.php'; ?>
</body>
</html>
