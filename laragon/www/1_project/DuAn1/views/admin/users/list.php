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

adminComponent('head', [
    'adminPageTitle' => 'Quản lý tài khoản — VietPhone Admin',
    'adminActiveNav' => 'users',
]);
adminComponent('sidebar');
?>
<main>
    <div class="eyebrow">Quản trị cửa hàng</div>
    <h1>Quản lý tài khoản</h1>
    <div class="subtitle">Đổi vai trò, khóa hoặc mở khóa tài khoản người dùng.</div>

    <?php if ($flash && !empty($flash['message'])) : ?>
        <div class="flash-message <?= e($flash['type'] ?? 'success') ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-label">Tổng tài khoản</div>
            <div class="stat-value"><?= count($users) ?></div>
        </div>
        <div class="stat-card c-amber">
            <div class="stat-label">Đang hoạt động</div>
            <div class="stat-value"><?= $activeUsers ?></div>
        </div>
        <div class="stat-card c-blue">
            <div class="stat-label">Cập nhật</div>
            <div class="stat-value stat-value-date"><?= date('d/m/Y') ?></div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-head">
            <h2>Danh sách tài khoản</h2>
            <div class="search">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" id="userSearch" placeholder="Tìm theo tên hoặc email...">
            </div>
        </div>

        <?php if (!empty($users)) : ?>
            <div class="table-scroll">
                <table id="userTable">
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
                                <td class="cell-id">#<?= $userId ?></td>
                                <td>
                                    <?php if (!empty($user['avatar'])) : ?>
                                        <img src="<?= e($user['avatar']) ?>" class="avatar" alt="">
                                    <?php else : ?>
                                        <div class="placeholder-thumb avatar-placeholder">—</div>
                                    <?php endif; ?>
                                </td>
                                <td class="cell-name user-name">
                                    <?= e($user['full_name'] ?? '') ?>
                                    <?php if ($isCurrentUser) : ?><span class="self-badge">Bạn</span><?php endif; ?>
                                </td>
                                <td class="cell-mono user-email"><?= e($user['email'] ?? '') ?></td>
                                <td class="cell-mono"><?= e($user['phone'] ?? '') ?></td>
                                <td>
                                    <form class="role-form" method="post" action="<?= BASE_URL_ADMIN ?>?act=user-update-role">
                                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                        <input type="hidden" name="user_id" value="<?= $userId ?>">
                                        <select class="role-select" name="role_id" <?= $isCurrentUser ? 'disabled' : '' ?>>
                                            <?php foreach ($roles as $role) : ?>
                                                <option value="<?= e($role['id']) ?>" <?= ($user['role_id'] ?? '') === $role['id'] ? 'selected' : '' ?>><?= e($role['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="action-button save" type="submit" <?= $isCurrentUser ? 'disabled' : '' ?>>Lưu</button>
                                    </form>
                                </td>
                                <td>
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
            <div class="empty-state">Chưa có tài khoản nào trong hệ thống.</div>
        <?php endif; ?>
    </div>
</main>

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
