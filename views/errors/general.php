<?php
$message = trim((string) ($message ?? 'Đã xảy ra lỗi. Vui lòng thử lại.'));
$title = trim((string) ($title ?? 'Không thể xử lý yêu cầu'));
$backUrl = $backUrl ?? BASE_URL;
$backLabel = $backLabel ?? 'Quay về trang chủ';
$pageTitle = $title . ' - VietPhone';
$pageCss = [];
storefrontComponent('storefront-head', compact('pageTitle', 'pageCss'));
include PATH_ROOT . 'views/components/header.php';
?>
<main class="storefront-page">
    <section class="storefront-empty">
        <div class="storefront-empty__icon" aria-hidden="true">!</div>
        <h2><?= e($title) ?></h2>
        <p><?= e($message) ?></p>
        <a class="btn-brand" href="<?= e($backUrl) ?>"><?= e($backLabel) ?></a>
    </section>
</main>
<?php include PATH_ROOT . 'views/components/footer.php'; ?>
</body>
</html>
