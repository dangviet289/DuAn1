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
    <style>
        :root {
            --crate-green: #0f172a;
            --crate-green-light: #1e293b;
            --papaya: #FD8201;
            --papaya-dark: #D86D00;
            --lime: #8BAE52;
            --cream: #f8fafc;
            --paper: #FFFFFF;
            --ink: #0f172a;
            --ink-soft: #64748b;
            --line: #e2e8f0;
            --radius: 14px;
        }
        * { box-sizing: border-box; }
        body { background: var(--cream); color: var(--ink); font-family: 'Manrope', system-ui, sans-serif; margin: 0; }
        h1, h2, h3, .brand-word { font-family: 'Fraunces', Georgia, serif; }
        .shell { display: flex; min-height: 100vh; }
        .sidebar { width: 240px; flex-shrink: 0; background: var(--crate-green); color: #F1EFE6; padding: 28px 20px; display: flex; flex-direction: column; gap: 32px; }
        .sidebar .brand { display: flex; align-items: center; gap: 10px; font-size: 21px; font-weight: 600; letter-spacing: 0.2px; }
        .sidebar nav { display: flex; flex-direction: column; gap: 4px; }
        .sidebar nav a { color: #CFE0D4; text-decoration: none; padding: 10px 12px; border-radius: 10px; font-size: 14.5px; font-weight: 500; display: flex; align-items: center; gap: 10px; transition: background .15s ease, color .15s ease; }
        .sidebar nav a:hover { background: rgba(255,255,255,0.06); color: #fff; }
        .sidebar nav a.active { background: var(--crate-green-light); color: #fff; box-shadow: inset 3px 0 0 var(--papaya); }
        .sidebar .back-home { margin-top: auto; border-top: 1px solid rgba(255,255,255,0.12); padding-top: 16px; }
        .sidebar .back-home a { color: #CFE0D4; text-decoration: none; font-size: 13.5px; }
        .main { flex: 1; padding: 32px 40px 60px; max-width: 1180px; }
        .topbar { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 28px; gap: 20px; flex-wrap: wrap; }
        .topbar .eyebrow { font-size: 12.5px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; color: var(--papaya-dark); margin-bottom: 6px; }
        .topbar h1 { font-size: 30px; font-weight: 600; margin: 0; color: var(--crate-green); }
        .topbar p { margin: 6px 0 0; color: var(--ink-soft); font-size: 14.5px; }
        .stat-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 28px; }
        .stat-crate { background: var(--paper); border: 1px solid var(--line); border-radius: var(--radius); padding: 18px 20px; position: relative; overflow: hidden; }
        .stat-crate::before { content: ""; position: absolute; top: 0; left: 0; width: 5px; height: 100%; background: var(--lime); }
        .stat-crate.papaya-accent::before { background: var(--papaya); }
        .stat-crate.green-accent::before { background: var(--crate-green); }
        .stat-crate .stat-label { font-size: 12.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: var(--ink-soft); margin-bottom: 8px; }
        .stat-crate .stat-value { font-family: 'Fraunces', serif; font-size: 30px; font-weight: 600; color: var(--crate-green); }
        .card-panel { background: var(--paper); border: 1px solid var(--line); border-radius: var(--radius); overflow: hidden; }
        .card-panel-head { padding: 18px 22px; display: flex; justify-content: space-between; align-items: center; gap: 16px; border-bottom: 1px solid var(--line); flex-wrap: wrap; }
        .card-panel-head h2 { font-size: 18px; font-weight: 600; margin: 0; color: var(--crate-green); }
        .search-box { position: relative; }
        .search-box input { border: 1px solid var(--line); border-radius: 9px; padding: 8px 14px 8px 34px; font-size: 13.5px; width: 230px; background: var(--cream); }
        .search-box input:focus { outline: none; border-color: var(--lime); background: #fff; }
        .search-box .icon { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--ink-soft); font-size: 13px; }
        table.product-table { width: 100%; border-collapse: collapse; margin: 0; }
        .product-table thead th { background: var(--cream); font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.7px; color: var(--ink-soft); padding: 12px 22px; border-bottom: 1px solid var(--line); text-align: left; }
        .product-table tbody tr { border-bottom: 1px solid var(--line); transition: background .1s ease; }
        .product-table tbody tr:last-child { border-bottom: none; }
        .product-table tbody tr:hover { background: #FCFAF4; }
        .product-table tbody td { padding: 14px 22px; font-size: 14.5px; vertical-align: middle; }
        .avatar { width: 48px; height: 48px; object-fit: cover; border-radius: 50%; border: 1px solid var(--line); }
        .placeholder-thumb { display: grid; place-items: center; color: var(--ink-soft); background: var(--cream); font-size: 10px; }
        .type-badge { display: inline-block; padding: 4px 11px; border-radius: 999px; font-size: 12px; font-weight: 600; background: rgba(139, 174, 82, 0.16); color: #4C6B2C; }
        .self-badge { display: inline-block; margin-top: 5px; color: var(--papaya-dark); font-size: 11px; font-weight: 700; }
        .flash-message { margin-bottom: 20px; padding: 13px 16px; border: 1px solid; border-radius: 11px; font-size: 13.5px; font-weight: 600; }
        .flash-message.success { color: #166534; border-color: #bbf7d0; background: #f0fdf4; }
        .flash-message.error { color: #991b1b; border-color: #fecaca; background: #fef2f2; }
        .role-form { display: flex; align-items: center; gap: 7px; min-width: 210px; }
        .role-select { min-height: 36px; padding: 0 30px 0 10px; border: 1px solid var(--line); border-radius: 8px; color: var(--ink); background: #fff; font: inherit; font-size: 12.5px; }
        .role-select:focus { outline: none; border-color: var(--lime); }
        .role-select:disabled { color: var(--ink-soft); background: var(--cream); cursor: not-allowed; }
        .action-button { min-height: 36px; padding: 0 11px; border: 1px solid transparent; border-radius: 8px; font: inherit; font-size: 12px; font-weight: 700; white-space: nowrap; cursor: pointer; }
        .action-button.save { color: #1d4ed8; border-color: #bfdbfe; background: #eff6ff; }
        .action-button.lock { color: #b91c1c; border-color: #fecaca; background: #fef2f2; }
        .action-button.unlock { color: #166534; border-color: #bbf7d0; background: #f0fdf4; }
        .action-button:hover { filter: brightness(.97); }
        .action-button:disabled { color: #94a3b8; border-color: var(--line); background: var(--cream); cursor: not-allowed; }
        .status-cell { min-width: 105px; }
        .empty-state { padding: 70px 20px; text-align: center; }
        .empty-state .stamp { width: 64px; height: 64px; border-radius: 50%; border: 2px dashed var(--line); display: flex; align-items: center; justify-content: center; font-size: 26px; margin: 0 auto 16px; color: var(--ink-soft); }
        .empty-state p { color: var(--ink-soft); font-size: 14.5px; margin-bottom: 16px; }
        @media (max-width: 900px) { .sidebar { display: none; } .main { padding: 24px; } .stat-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-word">VietPhone</span>
            </div>
            <nav>
                <a href="<?= BASE_URL_ADMIN ?>?act=product-list">🧺 Sản phẩm</a>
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
                    <div class="stat-value" style="font-size: 20px;"><?= date('d/m/Y') ?></div>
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
                                    <th style="width: 6%;">ID</th>
                                    <th style="width: 8%;">Avatar</th>
                                    <th style="width: 16%;">Họ tên</th>
                                    <th style="width: 18%;">Email</th>
                                    <th style="width: 14%;">SĐT</th>
                                    <th style="width: 24%;">Vai trò</th>
                                    <th style="width: 10%;">Trạng thái</th>
                                    <th style="width: 10%;">Thao tác</th>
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
                                                <div class="placeholder-thumb" style="width: 48px; height: 48px; border-radius: 50%;">No img</div>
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
                                            <span class="type-badge" style="background: <?= $isActive ? 'rgba(139, 174, 82, 0.16)' : 'rgba(220, 38, 38, 0.10)' ?>; color: <?= $isActive ? '#4C6B2C' : '#B91C1C' ?>;">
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
