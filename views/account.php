<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin tài khoản - VietPhone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/account.css?v=20260806">
</head>
<body>
<?php include './views/components/header.php'; ?>

<main class="account-shell">
    <nav class="page-breadcrumb" aria-label="Đường dẫn">
        <a href="<?= BASE_URL ?>">Trang chủ</a><span>/</span><span>Tài khoản</span>
    </nav>

    <div class="account-layout">
        <aside class="account-sidebar">
            <div class="account-person">
                <span class="account-avatar"><?= e(mb_strtoupper(mb_substr($user['full_name'] ?? 'V', 0, 1))) ?></span>
                <div><strong><?= e($user['full_name'] ?? '') ?></strong><span><?= e($user['email'] ?? '') ?></span></div>
            </div>
            <nav aria-label="Menu tài khoản">
                <a class="is-active" href="<?= BASE_URL ?>?act=account">Thông tin tài khoản</a>
                <a href="<?= BASE_URL ?>?act=my-orders">Đơn hàng của tôi</a>
                <a href="<?= BASE_URL ?>?act=cart">Giỏ hàng</a>
                <form method="post" action="<?= BASE_URL ?>?act=logout">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <button type="submit">Đăng xuất</button>
                </form>
            </nav>
        </aside>

        <div class="account-content">
            <?php if ($accountFlash) : ?>
                <div class="account-notice <?= e($accountFlash['type']) ?>" role="status"><?= e($accountFlash['message']) ?></div>
            <?php endif; ?>

            <section class="account-card">
                <div class="account-card__head">
                    <div><span class="eyebrow">Hồ sơ cá nhân</span><h1>Thông tin tài khoản</h1></div>
                    <span class="member-since">Thành viên từ <?= e(date('m/Y', strtotime($user['created_at'] ?? 'now'))) ?></span>
                </div>
                <form method="post" action="<?= BASE_URL ?>?act=account-update" class="form-grid">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <label><span>Tên đăng nhập</span><input name="username" value="<?= e($user['username'] ?? '') ?>" required autocomplete="username"></label>
                    <label><span>Họ và tên</span><input name="full_name" value="<?= e($user['full_name'] ?? '') ?>" required autocomplete="name"></label>
                    <label><span>Email</span><input type="email" name="email" value="<?= e($user['email'] ?? '') ?>" required autocomplete="email"></label>
                    <label><span>Số điện thoại</span><input type="tel" name="phone" value="<?= e($user['phone'] ?? '') ?>" required inputmode="numeric" autocomplete="tel"></label>
                    <div class="form-actions"><button class="primary-button" type="submit">Lưu thay đổi</button></div>
                </form>
            </section>

            <section class="account-card" id="addresses">
                <div class="account-card__head">
                    <div><span class="eyebrow">Giao hàng</span><h2>Sổ địa chỉ</h2></div>
                    <details class="address-create">
                        <summary class="outline-button">+ Thêm địa chỉ</summary>
                        <div class="address-editor address-editor--new">
                            <?php $addressItem = null; include './views/components/address-form.php'; ?>
                        </div>
                    </details>
                </div>

                <?php if (!$addresses) : ?>
                    <div class="empty-address"><strong>Chưa có địa chỉ nhận hàng</strong><span>Thêm địa chỉ để đặt hàng nhanh hơn.</span></div>
                <?php else : ?>
                    <div class="address-list">
                        <?php foreach ($addresses as $addressItem) : ?>
                            <article class="address-card">
                                <div class="address-card__main">
                                    <div class="address-title">
                                        <strong><?= e($addressItem['receiver_name']) ?></strong>
                                        <?php if (!empty($addressItem['is_default'])) : ?><span>Mặc định</span><?php endif; ?>
                                    </div>
                                    <p><?= e($addressItem['phone']) ?></p>
                                    <p><?= e(implode(', ', array_filter([$addressItem['address'], $addressItem['ward'], $addressItem['district'], $addressItem['city']]))) ?></p>
                                </div>
                                <div class="address-card__actions">
                                    <details>
                                        <summary>Sửa</summary>
                                        <div class="address-editor"><?php include './views/components/address-form.php'; ?></div>
                                    </details>
                                    <form method="post" action="<?= BASE_URL ?>?act=address-delete" onsubmit="return confirm('Xóa địa chỉ này?')">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                        <input type="hidden" name="address_id" value="<?= (int) $addressItem['id'] ?>">
                                        <button type="submit">Xóa</button>
                                    </form>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <section class="account-card">
                <div class="account-card__head"><div><span class="eyebrow">Bảo mật</span><h2>Đổi mật khẩu</h2></div></div>
                <form method="post" action="<?= BASE_URL ?>?act=account-password" class="form-grid">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <label class="full"><span>Mật khẩu hiện tại</span><input type="password" name="current_password" required autocomplete="current-password"></label>
                    <label><span>Mật khẩu mới</span><input type="password" name="new_password" minlength="8" required autocomplete="new-password"></label>
                    <label><span>Xác nhận mật khẩu mới</span><input type="password" name="confirm_password" minlength="8" required autocomplete="new-password"></label>
                    <div class="form-actions"><button class="primary-button" type="submit">Đổi mật khẩu</button></div>
                </form>
            </section>
        </div>
    </div>
</main>

<?php include './views/components/footer.php'; ?>
</body>
</html>
