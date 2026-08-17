<?php
$adminActiveNav = $adminActiveNav ?? '';
?>
<aside>
    <div class="brand">
        <div class="brand-mark">VP</div>
        <div class="brand-name">Viet<span>Phone</span></div>
    </div>

    <nav>
        <div class="nav-label">Quản trị cửa hàng</div>

        <?php if (isAdmin()) : ?>
            <a class="nav-item<?= $adminActiveNav === 'stats' ? ' active' : '' ?>" href="<?= BASE_URL_ADMIN ?>?act=admin-stats">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 16V9"/><path d="M12 16V5"/><path d="M17 16v-7"/></svg>
                Thống kê
            </a>
        <?php endif; ?>
        <a class="nav-item<?= $adminActiveNav === 'products' ? ' active' : '' ?>" href="<?= BASE_URL_ADMIN ?>?act=product-list">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7 12 3 4 7v10l8 4 8-4V7Z"/><path d="M4 7l8 4 8-4"/><path d="M12 11v10"/></svg>
            Sản phẩm
        </a>
        <a class="nav-item<?= $adminActiveNav === 'banners' ? ' active' : '' ?>" href="<?= BASE_URL_ADMIN ?>banners.php?act=list">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 9 6 4 3-2 3 2 6-4"/></svg>
            Banner
        </a>

        <?php if (isAdmin()) : ?>
            <a class="nav-item<?= $adminActiveNav === 'orders' ? ' active' : '' ?>" href="<?= BASE_URL_ADMIN ?>?act=order-list">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                Đơn hàng
            </a>
            <a class="nav-item<?= $adminActiveNav === 'users' ? ' active' : '' ?>" href="<?= BASE_URL_ADMIN ?>?act=user-list">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                Khách hàng
            </a>
            <a class="nav-item<?= $adminActiveNav === 'coupons' ? ' active' : '' ?>" href="<?= BASE_URL_ADMIN ?>?act=coupon-list">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m20.6 12.6-8-8H4v8.6l8 8a2 2 0 0 0 2.8 0l5.8-5.8a2 2 0 0 0 0-2.8Z"/><path d="M7.5 7.5h.01"/></svg>
                Khuyến mãi
            </a>
            <a class="nav-item<?= $adminActiveNav === 'reviews' ? ' active' : '' ?>" href="<?= BASE_URL_ADMIN ?>?act=review-list">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                Đánh giá
            </a>
        <?php endif; ?>
    </nav>

    <a class="back-link" href="<?= BASE_URL ?>">← Về trang chủ</a>
</aside>
