<?php
$pageTitle = 'Không tìm thấy trang - VietPhone';
$pageCss = [];
$message = $message ?? 'Trang bạn yêu cầu không tồn tại hoặc đã được di chuyển.';
storefrontComponent('storefront-head', compact('pageTitle', 'pageCss'));
include PATH_ROOT . 'views/components/header.php';
?>
<main class="storefront-page">
    <section class="empty-state-card">
        <div class="storefront-empty__icon" aria-hidden="true">404</div>
        <h1>Không tìm thấy nội dung</h1>
        <p><?= e($message) ?></p>
        <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
            <a class="btn-brand" href="<?= BASE_URL ?>">Về trang chủ</a>
            <a class="btn-outline-brand" href="<?= BASE_URL ?>?act=products">Xem sản phẩm</a>
        </div>
    </section>
</main>
<?php include PATH_ROOT . 'views/components/footer.php'; ?>
</body>
</html>
