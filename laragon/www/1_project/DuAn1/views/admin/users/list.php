<?php
$users = $users ?? [];
$roles = $roles ?? [];
$currentUserId = $currentUserId ?? (int) ($_SESSION['user_id'] ?? 0);
$csrfToken = $csrfToken ?? csrfToken();
$flash = $flash ?? null;
$activeUsers = 0;
foreach ($users as $user) {
    if ((int) ($user['is_active'] ?? 0) === 1) {
        $activeUsers++;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Quản lý tài khoản</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin-users-list.css?v=20260806">
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-word">VietPhone</span>
            </div>
            <nav>
                <a href="<?= BASE_URL_ADMIN ?>?act=product-list">🧺 Sản phẩm</a>
                <a href="<?= BASE_URL_ADMIN ?>banners.php?act=list">🖼️ Banner</a>
                <a href="<?= BASE_URL_ADMIN ?>?act=order-list">📦 Đơn hàng</a>
                <a href="<?= BASE_URL_ADMIN ?>?act=user-list" class="active">👤 Tài khoản</a>
                <a href="<?= BASE_URL_ADMIN ?>?act=coupon-list">🏷️ Khuyến mãi</a>
            </nav>
            <div class="back-home">
                <a href="<?= BASE_URL ?>">← Về trang chủ</a>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <div>
                    <div class="eyebrow">Quản trị cửa hàng</div>
                    <h1>Quản lý tài khoản</h1>
                    <p>Đổi vai trò, khóa hoặc mở khóa tài khoản người dùng.</p>
                </div>
            </div>

            <?php if ($flash && !empty($flash['message'])) : ?>
                <div class="flash-message <?= e($flash['type'] ?? 'success') ?>" role="alert">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>

            <div class="stat-row">
                <div class="stat-crate green-accent">
                    <div class="stat-label">Tổng tài khoản</div>
                    <div class="stat-value"><?= count($users) ?></div>
                </div>
                <div class="stat-crate papaya-accent">
                    <div class="stat-label">Đang hoạt động</div>
                    <div class="stat-value"><?= $activeUsers ?></div>
                </div>
                <div class="stat-crate">
                    <div class="stat-label">Cập nhật</div>
                    <div class="stat-value stat-value-date"><?= date('d/m/Y') ?></div>
                </div>
            </div>

            <div class="card-panel">
                <div class="card-panel-head">
                    <h2>Danh sách tài khoản</h2>
                    <div class="search-box">
                        <span class="icon">🔍</span>
                        <input type="text" id="userSearch" placeholder="Tìm theo tên hoặc email...">
                    </div>
                </div>

                <?php if (!empty($users)) : ?>
                    <div class="table-responsive">
                        <table class="product-table" id="userTable">
                            <thead>
                                <tr>
                                    <th>ID</th><th>Avatar</th><th>Họ tên</th><th>Email</th><th>SĐT</th><th>Vai trò</th><th>Trạng thái</th><th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user) :
                                    $userId = (int) ($user['id'] ?? 0);
                                    $isActive = (int) ($user['is_active'] ?? 0) === 1;
                                    $isCurrentUser = $userId === (int) $currentUserId;
                                ?>
                                    <tr>
                                        <td class="product-id">#<?= $userId ?></td>
                                        <td>
                                            <?php if (!empty($user['avatar'])) : ?>
                                                <img src="<?= htmlspecialchars($user['avatar']) ?>" class="avatar" alt="avatar">
                                            <?php else : ?>
                                                <div class="placeholder-thumb avatar-placeholder">No img</div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="product-name user-name">
                                            <?= e($user['full_name'] ?? '') ?>
                                            <?php if ($isCurrentUser) : ?><span class="self-badge">Tài khoản của bạn</span><?php endif; ?>
                                        </td>
                                        <td class="user-email"><?= htmlspecialchars($user['email'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($user['phone'] ?? '') ?></td>
                                        <td>
                                            <form class="role-form" method="post" action="<?= BASE_URL_ADMIN ?>?act=user-update-role">
                                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                                <input type="hidden" name="user_id" value="<?= $userId ?>">
                                                <select class="role-select" name="role_id" aria-label="Vai trò của <?= e($user['full_name'] ?? $user['email'] ?? '') ?>" <?= $isCurrentUser ? 'disabled' : '' ?>>
                                                    <?php foreach ($roles as $role) : ?>
                                                        <option value="<?= e($role['id']) ?>" <?= ($user['role_id'] ?? '') === $role['id'] ? 'selected' : '' ?>>
                                                            <?= e($role['name']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button class="action-button save" type="submit" <?= $isCurrentUser ? 'disabled' : '' ?>>Lưu role</button>
                                            </form>
                                        </td>
                                        <td class="status-cell">
                                            <span class="type-badge <?= $isActive ? 'status-active' : 'status-inactive' ?>">
                                                <?= $isActive ? 'Hoạt động' : 'Đã khóa' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="post" action="<?= BASE_URL_ADMIN ?>?act=user-update-status" onsubmit="return confirm('Bạn chắc chắn muốn <?= $isActive ? 'khóa' : 'mở khóa' ?> tài khoản này?');">
                                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                                <input type="hidden" name="user_id" value="<?= $userId ?>">
                                                <input type="hidden" name="is_active" value="<?= $isActive ? '0' : '1' ?>">
                                                <button class="action-button <?= $isActive ? 'lock' : 'unlock' ?>" type="submit" <?= $isCurrentUser ? 'disabled' : '' ?>>
                                                    <?= $isActive ? 'Khóa' : 'Mở khóa' ?>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else : ?>
                    <div class="empty-state">
                        <div class="stamp">👤</div>
                        <p>Chưa có tài khoản nào trong hệ thống.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        const userSearch = document.getElementById('userSearch');
        if (userSearch) {
            userSearch.addEventListener('input', function () {
                const term = this.value.trim().toLowerCase();
                document.querySelectorAll('#userTable tbody tr').forEach(function (row) {
                    const name = row.querySelector('.user-name').textContent.toLowerCase();
                    const email = row.querySelector('.user-email').textContent.toLowerCase();
                    row.style.display = name.includes(term) || email.includes(term) ? '' : 'none';
                });
            });
        }
    </script>
</body>
</html>
