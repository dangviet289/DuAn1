<?php
$pageTitle = 'Đánh giá đơn hàng #' . ((int) ($order['id'] ?? 0)) . ' - VietPhone';
$pageCss = ['orders.css', 'reviews.css'];
storefrontComponent('storefront-head', compact('pageTitle', 'pageCss'));
include PATH_ROOT . 'views/components/header.php';

$allReviewed = true;
foreach ($order['items'] as $item) {
    if (!isset($existingReviews[(int) $item['product_id']])) {
        $allReviewed = false;
        break;
    }
}
?>
<main class="orders-shell review-shell storefront-page">
    <nav class="page-breadcrumb">
        <a href="<?= BASE_URL ?>">Trang chủ</a><span>/</span>
        <a href="<?= BASE_URL ?>?act=my-orders">Đơn hàng</a><span>/</span>
        <a href="<?= BASE_URL ?>?act=order-detail&amp;id=<?= (int) $order['id'] ?>">#<?= (int) $order['id'] ?></a><span>/</span>
        <span>Đánh giá</span>
    </nav>

    <div class="orders-heading">
        <div>
            <span class="eyebrow">Đánh giá sản phẩm</span>
            <h1>Đơn hàng #<?= (int) $order['id'] ?></h1>
            <p>Chia sẻ trải nghiệm của bạn về sản phẩm đã mua.</p>
        </div>
        <a href="<?= BASE_URL ?>?act=order-detail&amp;id=<?= (int) $order['id'] ?>">← Quay lại đơn hàng</a>
    </div>

    <?php if ($reviewFlash) : storefrontComponent('storefront-alert', ['alertType' => $reviewFlash['type'], 'alertMessage' => $reviewFlash['message']]); endif; ?>

    <?php if ($allReviewed) : ?>
        <section class="review-all-done">
            <div class="review-done-icon" aria-hidden="true">✓</div>
            <h2>Bạn đã đánh giá tất cả sản phẩm!</h2>
            <p>Cảm ơn bạn đã dành thời gian chia sẻ trải nghiệm.</p>
            <a class="btn-brand" href="<?= BASE_URL ?>?act=my-orders">Quay lại đơn hàng</a>
        </section>
    <?php else : ?>
        <form method="post" action="<?= BASE_URL ?>?act=submit-review" class="review-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">

            <div class="review-items">
                <?php foreach ($order['items'] as $item) :
                    $productId = (int) $item['product_id'];
                    $reviewed = isset($existingReviews[$productId]);
                    $existingRating = $reviewed ? (int) $existingReviews[$productId]['rating'] : 0;
                    $existingComment = $reviewed ? (string) $existingReviews[$productId]['comment'] : '';
                ?>
                    <article class="review-item <?= $reviewed ? 'is-reviewed' : '' ?>">
                        <div class="review-item__product">
                            <img class="review-item__thumb" src="<?= e(normalizeProductImageUrl($item['thumbnail'] ?? '')) ?>" alt="<?= e($item['product_name'] ?? 'Sản phẩm') ?>">
                            <div class="review-item__info">
                                <strong>
                                    <?php if (!empty($item['slug'])) : ?>
                                        <a href="<?= BASE_URL ?>?act=product-detail&amp;slug=<?= urlencode($item['slug']) ?>"><?= e($item['product_name'] ?? 'Sản phẩm') ?></a>
                                    <?php else : ?>
                                        <?= e($item['product_name'] ?? 'Sản phẩm') ?>
                                    <?php endif; ?>
                                </strong>
                                <span><?= e(implode(' · ', array_filter([$item['color'] ?? '', $item['storage'] ?? '']))) ?> · x<?= (int) ($item['quantity'] ?? 1) ?></span>
                            </div>
                        </div>

                        <?php if ($reviewed) : ?>
                            <div class="review-item__existing">
                                <div class="review-stars-display">
                                    <?php for ($i = 1; $i <= 5; $i++) : ?>
                                        <span class="star-icon <?= $i <= $existingRating ? 'is-filled' : '' ?>">★</span>
                                    <?php endfor; ?>
                                    <span class="rating-text"><?= $existingRating ?>/5</span>
                                </div>
                                <?php if ($existingComment !== '') : ?>
                                    <p class="review-comment-text">"<?= e($existingComment) ?>"</p>
                                <?php endif; ?>
                                <span class="review-badge-done">✓ Đã đánh giá</span>
                            </div>
                        <?php else : ?>
                            <div class="review-item__form">
                                <label class="review-label">Chọn số sao</label>
                                <div class="star-rating" data-product-id="<?= $productId ?>">
                                    <?php for ($i = 5; $i >= 1; $i--) : ?>
                                        <input type="radio" name="rating_<?= $productId ?>" value="<?= $i ?>" id="star_<?= $productId ?>_<?= $i ?>" <?= $i === 5 ? 'checked' : '' ?>>
                                        <label for="star_<?= $productId ?>_<?= $i ?>" class="star-label" title="<?= $i ?> sao">★</label>
                                    <?php endfor; ?>
                                </div>
                                <label class="review-label" for="comment_<?= $productId ?>">Nhận xét của bạn</label>
                                <textarea name="comment_<?= $productId ?>" id="comment_<?= $productId ?>" class="review-textarea" placeholder="Chia sẻ trải nghiệm sử dụng sản phẩm..." maxlength="1000" rows="3"></textarea>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if (!$allReviewed) : ?>
                <div class="review-actions">
                    <button type="submit" class="btn-brand review-submit-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18"><path d="M22 2 11 13"/><path d="m22 2-7 20-4-9-9-4 20-7Z"/></svg>
                        Gửi đánh giá
                    </button>
                </div>
            <?php endif; ?>
        </form>
    <?php endif; ?>
</main>
<?php include PATH_ROOT . 'views/components/footer.php'; ?>
</body>
</html>
