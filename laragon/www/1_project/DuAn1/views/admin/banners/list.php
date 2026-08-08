<?php
$isStaffUser = isStaff();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Quản lý banner</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin-banners-list.css?v=20260806">
</head>

<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-word">VietPhone</span>
            </div>
            <nav>
                <a href="<?= BASE_URL_ADMIN ?>?act=product-list">🧺 Sản phẩm</a>
                <a href="<?= BASE_URL_ADMIN ?>banners.php?act=list" class="active">🖼️ Banner</a>
                <a href="<?= BASE_URL_ADMIN ?>?act=order-list">📦 Đơn hàng</a>
                <a href="<?= BASE_URL_ADMIN ?>?act=user-list">👤 Khách hàng</a>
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
                    <h1>Quản lý banner</h1>
                    <p>Quản lý banner hiển thị trên trang chủ, thay đổi thứ tự và trạng thái dễ dàng.</p>
                </div>
                <?php if (!$isStaffUser) : ?>
                    <a href="<?= BASE_URL_ADMIN ?>banners.php?act=create" class="btn-add">+ Thêm banner mới</a>
                <?php else : ?>
                    <div class="btn-add view-only-button">👁️ Chế độ xem</div>
                <?php endif; ?>
            </div>

            <?php if ($isStaffUser) : ?>
                <div class="alert alert-warning staff-warning" role="alert">
                    Tài khoản nhân viên chỉ có thể xem danh sách banner, không thể thêm hoặc chỉnh sửa nội dung.
                </div>
            <?php endif; ?>

            <div class="card-panel">
                <div class="card-panel-head">
                    <h2>Danh sách banner</h2>
                    <p class="text-muted"><?= count($banners) ?> banner đang có trong hệ thống.</p>
                </div>

                <?php if (!empty($banners)) : ?>
                    <div class="table-responsive">
                        <table class="table-banner">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Ảnh</th>
                                    <th>Tiêu đề</th>
                                    <th>Link</th>
                                    <th>Trạng thái</th>
                                    <th>Thứ tự</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($banners as $banner) : ?>
                                    <tr>
                                        <td><?= (int) $banner['id'] ?></td>
                                        <td><img src="<?= e($banner['image']) ?>" alt="Banner" class="banner-thumb"></td>
                                        <td><?= e($banner['title'] ?: 'Không có tiêu đề') ?></td>
                                        <td><a href="<?= e($banner['link'] ?: '#') ?>" target="_blank"><?= e($banner['link'] ?: 'Không có') ?></a></td>
                                        <td>
                                            <span class="badge-status <?= (int) $banner['is_active'] === 1 ? 'badge-active' : 'badge-hidden' ?>">
                                                <?= (int) $banner['is_active'] === 1 ? 'Hoạt động' : 'Ẩn' ?>
                                            </span>
                                        </td>
                                        <td><?= (int) $banner['sort_order'] ?></td>
                                        <td>
                                            <?php if ($isStaffUser) : ?>
                                                <span class="badge-status badge-view-only">Chỉ xem</span>
                                            <?php else : ?>
                                                <div class="row-actions">
                                                    <a href="<?= BASE_URL_ADMIN ?>banners.php?act=edit&id=<?= (int) $banner['id'] ?>" class="action-btn action-edit">Sửa</a>
                                                    <a href="<?= BASE_URL_ADMIN ?>banners.php?act=delete&id=<?= (int) $banner['id'] ?>" class="action-btn action-delete" onclick="return confirm('Bạn có chắc muốn xóa banner này?');">Xóa</a>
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
                        <div class="stamp">🖼️</div>
                        <h2>Chưa có banner nào</h2>
                        <p class="text-muted">Thêm banner mới để hiển thị nội dung quảng cáo trên trang chủ.</p>
                        <?php if (!$isStaffUser) : ?>
                            <a href="<?= BASE_URL_ADMIN ?>banners.php?act=create" class="btn-add">Thêm banner đầu tiên</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>

</html>
