<?php
$cartCount = 0;
foreach (($_SESSION['cart'] ?? []) as $cartItem) {
    $cartCount += (int) ($cartItem['quantity'] ?? 0);
}
$currentAct = (string) ($_GET['act'] ?? '/');
$isAuthenticated = isLoggedIn();
$accessFlash = pullFlashMessage('access');
?>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/components-header.css?v=20260806">

<?php if ($accessFlash) : ?>
    <div class="storefront-access-alert" role="alert"><?= e($accessFlash['message'] ?? 'Bạn không có quyền truy cập.') ?></div>
<?php endif; ?>

<header class="storefront-header">
    <div class="storefront-topbar">
        <div class="storefront-wrap">
            <div class="storefront-topbar__group">
                <a href="tel:18002044" aria-label="Gọi tổng đài 1800 2044">Hotline 1800.2044 · 7h30–22h00</a>
                <a href="<?= $isAuthenticated ? BASE_URL . '?act=my-orders' : BASE_URL . '?act=login' ?>">Tra cứu đơn hàng</a>
            </div>
            <div class="storefront-topbar__group storefront-topbar__right">
                <span>Giao hàng toàn quốc</span>
                <span>Đổi trả trong 30 ngày</span>
            </div>
        </div>
    </div>

    <div class="storefront-wrap storefront-mainbar">
        <a class="storefront-logo" href="<?= BASE_URL ?>" aria-label="VietPhone - Trang chủ">
            <span class="storefront-logo__mark">VP</span>
            <span class="storefront-logo__word">Viet<span>Phone</span></span>
        </a>

        <form action="<?= BASE_URL ?>" method="get" class="storefront-search" role="search">
            <input type="hidden" name="act" value="products">
            <input
                type="search"
                name="search"
                value="<?= e($_GET['search'] ?? '') ?>"
                placeholder="Bạn muốn tìm sản phẩm nào?"
                aria-label="Tìm kiếm sản phẩm"
            >
            <button type="submit" aria-label="Tìm kiếm">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.2-3.2"></path></svg>
            </button>
        </form>

        <nav class="storefront-actions" aria-label="Tiện ích tài khoản">
            <a class="storefront-action <?= $currentAct === 'cart' ? 'is-active' : '' ?>" href="<?= BASE_URL ?>?act=cart">
                <span class="storefront-action__icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="20" r="1"></circle><circle cx="19" cy="20" r="1"></circle><path d="M3 4h2l2.4 10.2a2 2 0 0 0 2 1.5h7.8a2 2 0 0 0 2-1.6L21 7H6"></path></svg>
                    <?php if ($cartCount > 0) : ?><span class="storefront-action__badge"><?= min(99, $cartCount) ?></span><?php endif; ?>
                </span>
                <span>Giỏ hàng</span>
            </a>

            <?php if ($isAuthenticated) : ?>
                <details class="account-menu">
                    <summary class="storefront-action">
                        <span class="storefront-action__icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"></circle><path d="M4 21a8 8 0 0 1 16 0"></path></svg>
                        </span>
                        <span><?= e($_SESSION['username'] ?? 'Tài khoản') ?></span>
                    </summary>
                    <div class="account-menu__panel">
                        <div class="account-menu__identity">
                            <strong><?= e($_SESSION['username'] ?? 'Tài khoản') ?></strong>
                            <span><?= e($_SESSION['email'] ?? '') ?></span>
                        </div>
                        <a href="<?= BASE_URL ?>?act=account">Thông tin tài khoản</a>
                        <a href="<?= BASE_URL ?>?act=my-orders">Đơn hàng của tôi</a>
                        <?php if (isAdmin()) : ?>
                            <a href="<?= BASE_URL_ADMIN ?>?act=product-list">Trang quản trị</a>
                        <?php elseif (isStaff()) : ?>
                            <a href="<?= BASE_URL ?>?act=staff-dashboard">Trang nhân viên</a>
                        <?php endif; ?>
                        <form method="post" action="<?= BASE_URL ?>?act=logout">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <button type="submit">Đăng xuất</button>
                        </form>
                    </div>
                </details>
            <?php else : ?>
                <a class="storefront-action <?= in_array($currentAct, ['login', 'register'], true) ? 'is-active' : '' ?>" href="<?= BASE_URL ?>?act=login">
                    <span class="storefront-action__icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"></circle><path d="M4 21a8 8 0 0 1 16 0"></path></svg>
                    </span>
                    <span>Đăng nhập</span>
                </a>
            <?php endif; ?>
        </nav>
    </div>

    <nav class="storefront-categories" aria-label="Danh mục chính">
        <div class="storefront-wrap">
            <a class="<?= $currentAct === '/' ? 'is-active' : '' ?>" href="<?= BASE_URL ?>">Trang chủ</a>
            <a class="<?= in_array($currentAct, ['products', 'category'], true) ? 'is-active' : '' ?>" href="<?= BASE_URL ?>?act=products">Tất cả sản phẩm</a>
            <a href="<?= BASE_URL ?>?act=category&amp;slug=dien-thoai">Điện thoại</a>
            <a href="<?= BASE_URL ?>?act=category&amp;slug=laptop">Laptop</a>
            <a href="<?= BASE_URL ?>?act=products&amp;featured=1">Sản phẩm nổi bật</a>
            <?php if ($isAuthenticated) : ?><a class="storefront-categories__orders" href="<?= BASE_URL ?>?act=my-orders">Đơn hàng của tôi</a><?php endif; ?>
        </div>
    </nav>
</header>
