<?php
$reviews = $reviews ?? [];
$reviewCount = count($reviews);
$totalRating = 0;
foreach ($reviews as $r) {
    $totalRating += (int) ($r['rating'] ?? 5);
}
$avgRating = $reviewCount > 0 ? round($totalRating / $reviewCount, 1) : 0;

adminComponent('head', [
    'adminPageTitle' => 'Quản lý đánh giá — VietPhone Admin',
    'adminActiveNav' => 'reviews',
    'adminExtraCss' => ['admin-reviews-list.css'],
]);
adminComponent('sidebar');
?>
<main>
    <div class="eyebrow">Quản trị cửa hàng</div>
    <h1>Quản lý đánh giá khách hàng</h1>
    <div class="subtitle">Danh sách tất cả đánh giá sản phẩm từ khách hàng sau khi mua hàng.</div>

    <?php if ($reviewFlash) : ?>
        <div class="flash-message <?= e($reviewFlash['type'] ?? 'success') ?>"><?= e($reviewFlash['message'] ?? '') ?></div>
    <?php endif; ?>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-label">Tổng đánh giá</div>
            <div class="stat-value"><?= $reviewCount ?></div>
        </div>
        <div class="stat-card c-amber">
            <div class="stat-label">Điểm trung bình</div>
            <div class="stat-value"><?= $avgRating ?> / 5 ★</div>
        </div>
        <div class="stat-card c-blue">
            <div class="stat-label">Cập nhật</div>
            <div class="stat-value stat-value-date"><?= date('d/m/Y') ?></div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-head">
            <h2>Danh sách đánh giá</h2>
            <div class="search">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" id="reviewSearch" placeholder="Tìm theo tên khách, sản phẩm...">
            </div>
        </div>

        <div class="filters">
            <button type="button" class="chip active" data-filter="all">Tất cả</button>
            <button type="button" class="chip" data-filter="5">5 ★</button>
            <button type="button" class="chip" data-filter="4">4 ★</button>
            <button type="button" class="chip" data-filter="3">3 ★</button>
            <button type="button" class="chip" data-filter="2">2 ★</button>
            <button type="button" class="chip" data-filter="1">1 ★</button>
        </div>

        <?php if (!empty($reviews)) : ?>
            <div class="table-scroll">
                <table id="reviewTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Sản phẩm</th>
                            <th>Khách hàng</th>
                            <th>Đánh giá</th>
                            <th>Nội dung nhận xét</th>
                            <th>Mã đơn</th>
                            <th>Ngày đánh giá</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reviews as $rev) :
                            $rating = (int) ($rev['rating'] ?? 5);
                            $customer = (string) ($rev['customer_name'] ?? 'Khách hàng');
                            $productName = (string) ($rev['product_name'] ?? 'Sản phẩm');
                        ?>
                            <tr data-rating="<?= $rating ?>" data-search="<?= e(strtolower($customer . ' ' . $productName)) ?>">
                                <td class="cell-id">#<?= (int) $rev['id'] ?></td>
                                <td>
                                    <div class="product-cell">
                                        <img src="<?= e(normalizeProductImageUrl($rev['product_thumbnail'] ?? '')) ?>" alt="" class="mini-thumb">
                                        <span><?= e($productName) ?></span>
                                    </div>
                                </td>
                                <td class="cell-name"><?= e($customer) ?></td>
                                <td>
                                    <div class="star-badge star-<?= $rating ?>">
                                        <?php for ($i = 1; $i <= 5; $i++) : ?>
                                            <span><?= $i <= $rating ? '★' : '☆' ?></span>
                                        <?php endfor; ?>
                                        <small>(<?= $rating ?>)</small>
                                    </div>
                                </td>
                                <td class="cell-comment"><?= e($rev['comment'] ?: 'Không có lời nhắn') ?></td>
                                <td class="cell-mono">#<?= (int) $rev['order_id'] ?></td>
                                <td class="cell-mono"><?= e(formatDateTimeVi($rev['created_at'])) ?></td>
                                <td>
                                    <form method="post" action="<?= BASE_URL_ADMIN ?>?act=review-delete" onsubmit="return confirm('Bạn chắc chắn muốn xóa đánh giá này?')">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                        <input type="hidden" name="review_id" value="<?= (int) $rev['id'] ?>">
                                        <button type="submit" class="btn-delete" title="Xóa đánh giá">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" width="16" height="16"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="table-foot">
                <span id="visibleCount">Hiển thị <?= $reviewCount ?> / <?= $reviewCount ?> đánh giá</span>
            </div>
        <?php else : ?>
            <div class="empty-state">Chưa có đánh giá nào trong hệ thống.</div>
        <?php endif; ?>
    </div>
</main>

<script>
(function () {
    const searchInput = document.getElementById('reviewSearch');
    const chips = document.querySelectorAll('.chip[data-filter]');
    const rows = document.querySelectorAll('#reviewTable tbody tr');
    const visibleCount = document.getElementById('visibleCount');
    const total = rows.length;
    let activeFilter = 'all';

    function applyFilters() {
        const term = (searchInput?.value || '').trim().toLowerCase();
        let shown = 0;
        rows.forEach(function (row) {
            const rating = row.dataset.rating || '';
            const searchData = row.dataset.search || '';
            const matchesSearch = !term || searchData.includes(term);
            const matchesFilter = activeFilter === 'all' || rating === activeFilter;
            const visible = matchesSearch && matchesFilter;
            row.style.display = visible ? '' : 'none';
            if (visible) shown++;
        });
        if (visibleCount) visibleCount.textContent = 'Hiển thị ' + shown + ' / ' + total + ' đánh giá';
    }

    searchInput?.addEventListener('input', applyFilters);
    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            chips.forEach(function (item) { item.classList.remove('active'); });
            chip.classList.add('active');
            activeFilter = chip.dataset.filter || 'all';
            applyFilters();
        });
    });
})();
</script>
</body>
</html>
