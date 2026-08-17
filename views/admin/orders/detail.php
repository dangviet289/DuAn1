<?php
$order = $order ?? [];
$items = $items ?? [];
$flash = pullFlashMessage('order');

$orderId = (int) ($order['id'] ?? 0);
$status = (string) ($order['status'] ?? 'pending');
$createdAt = $order['created_at'] ?? '';
$createdTimestamp = $createdAt ? strtotime($createdAt) : false;
$orderCode = 'DH-' . ($createdTimestamp ? date('Ymd', $createdTimestamp) : date('Ymd')) . '-' . str_pad((string) $orderId, 4, '0', STR_PAD_LEFT);

$statusRank = ['pending' => 0, 'confirmed' => 1, 'shipping' => 2, 'delivered' => 3, 'completed' => 4, 'cancelled' => -1];
$currentRank = $statusRank[$status] ?? 0;

$timeline = [
    ['title' => 'Đơn hàng được tạo', 'done' => true, 'time' => $createdTimestamp ? date('H:i:s — d/m/Y', $createdTimestamp) : '—'],
    ['title' => $status === 'pending' ? 'Chờ admin xác nhận' : 'Admin đã xác nhận', 'done' => $currentRank >= 1, 'time' => '—'],
    ['title' => 'Đóng gói & bàn giao vận chuyển', 'done' => $currentRank >= 2, 'time' => '—'],
    ['title' => 'Đã giao hàng (Chờ khách nhận)', 'done' => $currentRank >= 3, 'time' => '—'],
    ['title' => 'Khách đã nhận & Hoàn thành', 'done' => $currentRank >= 4, 'time' => '—'],
];

$paymentStatus = (string) ($order['payment_status'] ?? 'unpaid');
$paymentBadgeClass = $paymentStatus === 'paid' ? 'badge-paid' : 'badge-pending';
$paymentBadgeLabel = $paymentStatus === 'paid' ? 'đã thanh toán' : 'chờ đối soát';

adminComponent('head', [
    'adminPageTitle' => 'Đơn hàng #' . $orderId . ' — VietPhone Admin',
    'adminActiveNav' => 'orders',
]);
adminComponent('sidebar');
?>
<main class="order-detail-main">
    <div class="page-header">
        <div>
            <div class="order-code">ĐƠN HÀNG #<?= e($orderCode) ?></div>
            <h1>Chi tiết đơn hàng</h1>
        </div>
        <div class="row-actions">
            <a href="<?= BASE_URL_ADMIN ?>?act=order-list" class="btn-back">← Danh sách đơn</a>
            <?php if ($status === 'pending') : ?>
                <form method="post" action="<?= BASE_URL_ADMIN ?>?act=admin-order-confirm" onsubmit="return confirm('Xác nhận đơn hàng này?')">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="order_id" value="<?= $orderId ?>">
                    <input type="hidden" name="status" value="confirmed">
                    <button type="submit" class="btn-confirm">Xác nhận đơn</button>
                </form>
            <?php elseif ($status === 'confirmed') : ?>
                <form method="post" action="<?= BASE_URL_ADMIN ?>?act=admin-order-confirm" onsubmit="return confirm('Đóng gói & bàn giao đơn hàng này?')">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="order_id" value="<?= $orderId ?>">
                    <input type="hidden" name="status" value="shipping">
                    <button type="submit" class="btn-confirm" style="background:#2563eb;">📦 Đã đóng gói &amp; bàn giao</button>
                </form>
            <?php elseif ($status === 'shipping') : ?>
                <form method="post" action="<?= BASE_URL_ADMIN ?>?act=admin-order-confirm" onsubmit="return confirm('Xác nhận thông báo đã giao hàng thành công?')">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="order_id" value="<?= $orderId ?>">
                    <input type="hidden" name="status" value="delivered">
                    <button type="submit" class="btn-confirm" style="background:#16a34a;">🚚 Đã giao hàng thành công</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($flash) : ?>
        <div class="flash-message <?= e($flash['type'] ?? 'success') ?>"><?= e($flash['message'] ?? '') ?></div>
    <?php endif; ?>

    <?php if ($status === 'pending') : ?>
        <div class="alert-strip">
            <span class="pulse-dot"></span>
            <span><b>ĐƠN HÀNG MỚI</b> — cần xác nhận trong 30 phút</span>
            <span style="margin-left:auto;color:var(--muted);font-family:var(--mono);font-size:12px;">nhận lúc <?= $createdTimestamp ? date('H:i:s', $createdTimestamp) : '—' ?></span>
        </div>
    <?php endif; ?>

    <div class="order-detail-grid">
        <div>
            <div class="detail-card">
                <div class="detail-card-label">Sản phẩm đặt mua</div>

                <?php if (!empty($items)) : ?>
                    <?php foreach ($items as $item) : ?>
                        <?php
                        $variantParts = array_filter([$item['color'] ?? '', $item['storage'] ?? '']);
                        $sku = $item['variant_sku'] ?? '';
                        ?>
                        <div class="detail-product">
                            <div class="detail-product-thumb">
                                <?php if (!empty($item['thumbnail'])) : ?>
                                    <img src="<?= e(normalizeProductImageUrl($item['thumbnail'])) ?>" alt="<?= e($item['product_name'] ?? 'Sản phẩm') ?>">
                                <?php else : ?>
                                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke="var(--teal)" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="3" width="12" height="18" rx="2"></rect></svg>
                                <?php endif; ?>
                            </div>
                            <div>
                                <div class="cell-name"><?= e($item['product_name'] ?? 'Sản phẩm') ?></div>
                                <?php if ($sku !== '') : ?><div class="cell-mono">SKU: <?= e($sku) ?></div><?php endif; ?>
                            </div>
                        </div>

                        <table class="detail-table">
                            <?php if (!empty($variantParts)) : ?>
                                <tr><td class="k">Phiên bản</td><td class="v"><?= e(implode(' · ', $variantParts)) ?></td></tr>
                            <?php endif; ?>
                            <tr><td class="k">Số lượng</td><td class="v">x<?= (int) ($item['quantity'] ?? 1) ?></td></tr>
                            <tr><td class="k">Đơn giá</td><td class="v"><?= number_format((float) ($item['price'] ?? 0), 0, ',', '.') ?> ₫</td></tr>
                            <tr><td class="k">Thành tiền</td><td class="v"><?= number_format(((float) ($item['price'] ?? 0)) * ((int) ($item['quantity'] ?? 1)), 0, ',', '.') ?> ₫</td></tr>
                        </table>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="subtitle">Không có sản phẩm trong đơn hàng.</p>
                <?php endif; ?>

                <table class="detail-table">
                    <tr><td class="k">Phí vận chuyển</td><td class="v"><?= number_format((float) ($order['shipping_fee'] ?? 0), 0, ',', '.') ?> ₫</td></tr>
                    <?php if ((float) ($order['discount'] ?? 0) > 0) : ?>
                        <tr><td class="k">Giảm giá</td><td class="v">−<?= number_format((float) $order['discount'], 0, ',', '.') ?> ₫</td></tr>
                    <?php endif; ?>
                </table>

                <div class="detail-price-row">
                    <span class="subtitle">Tổng thanh toán</span>
                    <span class="amount"><?= number_format((float) ($order['total_price'] ?? 0), 0, ',', '.') ?> ₫</span>
                </div>
            </div>

            <div class="detail-card">
                <div class="detail-card-label">Trạng thái xử lý</div>
                <div class="detail-timeline">
                    <?php foreach ($timeline as $step) : ?>
                        <div class="detail-tl-item<?= empty($step['done']) ? ' future' : '' ?>">
                            <div class="<?= empty($step['done']) ? 'subtitle' : 'cell-name' ?>"><?= e($step['title']) ?></div>
                            <div class="cell-mono" style="margin-top:2px;"><?= e($step['time']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div>
            <div class="detail-card">
                <div class="detail-card-label">Khách hàng</div>
                <div class="detail-field"><div class="k">Họ và tên</div><div class="v"><?= e($order['receiver_name'] ?? $order['customer_name'] ?? '—') ?></div></div>
                <div class="detail-field"><div class="k">Số điện thoại</div><div class="v mono"><?= e($order['phone'] ?? '—') ?></div></div>
                <?php if (!empty($order['customer_email'])) : ?>
                    <div class="detail-field"><div class="k">Email</div><div class="v mono"><?= e($order['customer_email']) ?></div></div>
                <?php endif; ?>
                <div class="detail-field"><div class="k">Địa chỉ giao hàng</div><div class="v"><?= e($order['address'] ?? '—') ?></div></div>
                <div class="detail-field">
                    <div class="k">Phương thức thanh toán</div>
                    <div class="v"><?= e(paymentMethodLabel($order['payment_method'] ?? 'cod')) ?> — <span class="badge <?= $paymentBadgeClass ?>"><?= e($paymentBadgeLabel) ?></span></div>
                </div>
                <div class="detail-field"><div class="k">Ghi chú của khách</div><div class="v"><?= e($order['note'] ?: 'Không có') ?></div></div>
            </div>

            <div class="detail-card">
                <div class="detail-card-label">Nguồn đơn hàng</div>
                <div class="detail-field"><div class="k">Kênh bán</div><div class="v">Website chính thức</div></div>
                <div class="detail-field"><div class="k">Trạng thái đơn</div><div class="v"><?= e(orderStatusLabel($status)) ?></div></div>
                <div class="detail-field"><div class="k">Mã đơn hệ thống</div><div class="v mono">#<?= $orderId ?></div></div>
            </div>
        </div>
    </div>

    <div class="detail-footer-note">
        <?php if ($status === 'pending') : ?>
            Xác nhận đơn để chuyển sang bước tiếp theo trong quy trình xử lý.
        <?php elseif ($status === 'delivered') : ?>
            Đơn hàng đã được thông báo giao hàng thành công. Đang chờ khách hàng xác nhận đã nhận hàng.
        <?php else : ?>
            Đơn hàng đang ở trạng thái: <?= e(orderStatusLabel($status)) ?>.
        <?php endif; ?>
    </div>
</main>
</body>
</html>
