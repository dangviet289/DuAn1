<?php
$isStaffUser = isStaff();
$banners = $banners ?? [];

adminComponent('head', [
    'adminPageTitle' => 'Quản lý banner — VietPhone Admin',
    'adminActiveNav' => 'banners',
]);
adminComponent('sidebar');
?>
<main>
    <div class="page-header">
        <div>
            <div class="eyebrow">Quản trị cửa hàng</div>
            <h1>Quản lý banner</h1>
            <div class="subtitle">Quản lý banner hiển thị trên trang chủ, thay đổi thứ tự và trạng thái dễ dàng.</div>
        </div>
        <?php if (!$isStaffUser) : ?>
            <a href="<?= BASE_URL_ADMIN ?>banners.php?act=create" class="btn-add">+ Thêm banner mới</a>
        <?php else : ?>
            <div class="btn-add view-only-button">Chế độ xem</div>
        <?php endif; ?>
    </div>

    <?php if ($isStaffUser) : ?>
        <div class="staff-notice">Tài khoản nhân viên chỉ có thể xem danh sách banner, không thể thêm hoặc chỉnh sửa nội dung.</div>
    <?php endif; ?>

    <div class="table-card">
        <div class="table-head">
            <h2>Danh sách banner</h2>
            <p class="table-head-meta"><?= count($banners) ?> banner đang có trong hệ thống.</p>
        </div>

        <?php if (!empty($banners)) : ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Ảnh</th><th>Tiêu đề</th><th>Link</th><th>Trạng thái</th><th>Thứ tự</th><th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($banners as $banner) : ?>
                            <tr>
                                <td class="cell-id">#<?= (int) $banner['id'] ?></td>
                                <td><img src="<?= e($banner['image']) ?>" alt="" class="banner-thumb"></td>
                                <td class="cell-name"><?= e($banner['title'] ?: 'Không có tiêu đề') ?></td>
                                <td class="cell-addr"><a href="<?= e($banner['link'] ?: '#') ?>" target="_blank"><?= e($banner['link'] ?: 'Không có') ?></a></td>
                                <td>
                                    <span class="type-badge <?= (int) $banner['is_active'] === 1 ? 'status-active' : 'status-disabled' ?>">
                                        <?= (int) $banner['is_active'] === 1 ? 'Hoạt động' : 'Ẩn' ?>
                                    </span>
                                </td>
                                <td class="cell-mono"><?= (int) $banner['sort_order'] ?></td>
                                <td>
                                    <?php if ($isStaffUser) : ?>
                                        <span class="type-badge">Chỉ xem</span>
                                    <?php else : ?>
                                        <div class="row-actions">
                                            <a href="<?= BASE_URL_ADMIN ?>banners.php?act=edit&amp;id=<?= (int) $banner['id'] ?>" class="action-link edit">Sửa</a>
                                            <a href="<?= BASE_URL_ADMIN ?>banners.php?act=delete&amp;id=<?= (int) $banner['id'] ?>" class="action-link delete" onclick="return confirm('Bạn có chắc muốn xóa banner này?');">Xóa</a>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <div class="empty-state">
                Chưa có banner nào.
                <?php if (!$isStaffUser) : ?>
                    <br><br><a href="<?= BASE_URL_ADMIN ?>banners.php?act=create" class="btn-add">Thêm banner đầu tiên</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
