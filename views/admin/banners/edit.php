<?php
$bannerId = (int) ($banner['id'] ?? 0);
$bannerImage = (string) ($banner['image'] ?? '');
$bannerTitle = (string) ($banner['title'] ?? '');
$bannerActive = (int) ($banner['is_active'] ?? 0) === 1;

$adminPageTitle = 'Chỉnh sửa banner — VietPhone Admin';
$adminActiveNav = 'banners';
$adminUseBootstrap = true;
$adminFormPage = true;
adminComponent('head', compact('adminPageTitle', 'adminActiveNav', 'adminUseBootstrap', 'adminFormPage'));
adminComponent('sidebar');
?>
<main>
    <div class="page-header">
        <div>
            <div class="edit-badge">Chỉnh sửa · #<?= $bannerId ?></div>
            <div class="eyebrow">Quản trị banner</div>
            <h1>Chỉnh sửa banner</h1>
            <div class="subtitle">Cập nhật nội dung hoặc trạng thái banner hiển thị trên trang chủ.</div>
        </div>
        <a href="<?= BASE_URL_ADMIN ?>banners.php?act=list" class="btn-back">← Danh sách banner</a>
    </div>

    <form method="POST" action="<?= BASE_URL_ADMIN ?>banners.php?act=update" id="bannerForm" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $bannerId ?>">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <div class="admin-edit-grid">
            <div>
                <?php
                $currentImage = $bannerImage;
                require PATH_ROOT . 'views/admin/banners/_image-section.php';
                ?>

                <section class="form-section">
                    <div class="form-section__head">
                        <div>
                            <h2>Nội dung &amp; hiển thị</h2>
                            <p>Tiêu đề, link đích và thứ tự sắp xếp.</p>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="title">Tiêu đề</label>
                            <input type="text" name="title" id="title" class="form-control" value="<?= e($bannerTitle) ?>" placeholder="Khuyến mãi mùa hè...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="sort_order">Thứ tự hiển thị</label>
                            <input type="number" min="0" name="sort_order" id="sort_order" class="form-control" value="<?= (int) ($banner['sort_order'] ?? 0) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="link">Link khi click</label>
                            <input type="text" name="link" id="link" class="form-control" value="<?= e($banner['link'] ?? '') ?>" placeholder="?act=product-detail&amp;slug=...">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= $bannerActive ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active">Hiển thị banner trên trang chủ</label>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="form-actions-sticky">
                    <span class="hint">Ảnh nên tỷ lệ ngang rộng, tối thiểu 1200px.</span>
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-primary px-4">Lưu thay đổi</button>
                        <a href="<?= BASE_URL_ADMIN ?>banners.php?act=list" class="btn btn-secondary">Hủy</a>
                    </div>
                </div>
            </div>

            <aside class="form-sticky-aside">
                <div class="preview-card">
                    <h3>Xem trước</h3>
                    <div class="banner-preview-box">
                        <img id="previewImage" src="<?= e($bannerImage) ?>" alt="Preview banner">
                    </div>
                    <div class="preview-meta mt-3">
                        <div><span>Tiêu đề</span><strong id="previewTitle"><?= e($bannerTitle !== '' ? $bannerTitle : '—') ?></strong></div>
                        <div><span>Trạng thái</span><strong id="previewStatus"><?= $bannerActive ? 'Đang hiển thị' : 'Ẩn' ?></strong></div>
                        <div><span>Thứ tự</span><strong><?= (int) ($banner['sort_order'] ?? 0) ?></strong></div>
                    </div>
                </div>
            </aside>
        </div>
    </form>
</main>

<?php $fallbackImage = $bannerImage; require PATH_ROOT . 'views/admin/banners/_image-script.php'; ?>
</body>
</html>
