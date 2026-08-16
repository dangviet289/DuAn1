<?php
$banner = $banner ?? [];
$bannerImage = $bannerImage ?? ($banner['image'] ?? '');
adminComponent('head', [
    'adminPageTitle' => 'Chi tiết banner — VietPhone Admin',
    'adminActiveNav' => 'banners',
]);
adminComponent('sidebar');
?>
<main>
    <div class="page-header">
        <div>
            <div class="eyebrow">Quản trị cửa hàng</div>
            <h1>Chi tiết banner</h1>
            <div class="subtitle">Xem thông tin chi tiết của banner (chỉ xem).</div>
        </div>
        <?php if (isAdmin()) : ?>
            <a href="<?= BASE_URL_ADMIN ?>banners.php?act=edit&amp;id=<?= (int) $banner['id'] ?>" class="btn-add">Sửa banner</a>
        <?php endif; ?>
    </div>

    <div class="table-card detail-card">
        <div class="detail-row">
            <label>ID</label>
            <div>#<?= (int) $banner['id'] ?></div>
        </div>
        <div class="detail-row">
            <label>Hình ảnh</label>
            <div><img src="<?= e($bannerImage) ?>" alt="" style="max-width:320px;height:auto;border:1px solid #ddd;padding:6px;background:#fff"></div>
        </div>
        <div class="detail-row">
            <label>Tiêu đề</label>
            <div><?= e($banner['title'] ?? '') ?></div>
        </div>
        <div class="detail-row">
            <label>Link</label>
            <div><?= $banner['link'] ? '<a href="' . e($banner['link']) . '" target="_blank">' . e($banner['link']) . '</a>' : 'Không có' ?></div>
        </div>
        <div class="detail-row">
            <label>Trạng thái</label>
            <div><?= (int) ($banner['is_active'] ?? 0) === 1 ? 'Hoạt động' : 'Ẩn' ?></div>
        </div>
        <div class="detail-row">
            <label>Thứ tự</label>
            <div><?= (int) ($banner['sort_order'] ?? 0) ?></div>
        </div>

        <p class="mt-3"><a href="<?= BASE_URL_ADMIN ?>banners.php?act=list" class="btn btn-secondary">← Danh sách banner</a></p>
    </div>
</main>
</body>
</html>
