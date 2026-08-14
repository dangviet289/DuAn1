<?php
$isStaffUser = isStaff();
$products = $products ?? [];

$totalProducts = count($products);
$typeCount = 0;
if (!empty($products)) {
    $types = [];
    foreach ($products as $p) {
        $types[$p['type'] ?? ''] = true;
    }
    $typeCount = count($types);
}

adminComponent('head', [
    'adminPageTitle' => 'Quản lý sản phẩm — VietPhone Admin',
    'adminActiveNav' => 'products',
]);
adminComponent('sidebar');
?>
<main>
    <div class="page-header">
        <div>
            <div class="eyebrow">Quản trị cửa hàng</div>
            <h1>Quản lý sản phẩm</h1>
            <div class="subtitle">Theo dõi, chỉnh sửa và bổ sung sản phẩm đang bán trên gian hàng.</div>
        </div>
        <?php if (!$isStaffUser) : ?>
            <a href="<?= BASE_URL_ADMIN ?>?act=product-create" class="btn-add">+ Thêm sản phẩm mới</a>
        <?php else : ?>
            <div class="btn-add view-only-button">Chế độ xem</div>
        <?php endif; ?>
    </div>

    <?php if ($isStaffUser) : ?>
        <div class="staff-notice">Tài khoản nhân viên chỉ có thể xem danh sách sản phẩm, không thể tạo hoặc chỉnh sửa dữ liệu.</div>
    <?php endif; ?>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-label">Tổng sản phẩm</div>
            <div class="stat-value"><?= $totalProducts ?></div>
        </div>
        <div class="stat-card c-amber">
            <div class="stat-label">Loại sản phẩm</div>
            <div class="stat-value"><?= $typeCount ?></div>
        </div>
        <div class="stat-card c-blue">
            <div class="stat-label">Cập nhật gần nhất</div>
            <div class="stat-value stat-value-date"><?= date('d/m/Y') ?></div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-head">
            <h2>Danh sách sản phẩm</h2>
            <div class="search">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" id="productSearch" placeholder="Tìm theo tên sản phẩm...">
            </div>
        </div>

        <?php if (!empty($products)) : ?>
            <div class="table-scroll">
                <table id="productTable">
                    <thead>
                        <tr>
                            <th>Mã SP</th><th>Tên sản phẩm</th><th>Loại</th><th>Ảnh</th><th>Giá từ</th><th>Tồn kho</th><th>Mô tả</th><th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product) : ?>
                            <?php $productId = (int) ($product['product_id'] ?? $product['id'] ?? 0); ?>
                            <tr>
                                <td class="cell-id">#<?= $productId ?></td>
                                <td class="cell-name product-name"><?= e($product['name'] ?? '') ?></td>
                                <td><span class="type-badge"><?= e($product['type'] ?? '') ?></span></td>
                                <td>
                                        <?php if (!empty($product['thumbnail'])) : ?>
                                            <img src="<?= e(image_url($product['thumbnail'])) ?>" alt="" class="product-thumb">
                                    <?php else : ?>
                                        <div class="placeholder-thumb">No img</div>
                                    <?php endif; ?>
                                </td>
                                <td class="cell-total"><?= number_format((float) ($product['price'] ?? 0), 0, ',', '.') ?>₫</td>
                                <td><span class="type-badge"><?= (int) ($product['stock'] ?? 0) ?> sp</span></td>
                                <td><div class="product-desc"><?= e($product['description'] ?? '') ?></div></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="<?= BASE_URL ?>?act=product-detail&amp;slug=<?= urlencode($product['slug'] ?? '') ?>" class="action-link">Xem</a>
                                        <?php if (!$isStaffUser) : ?>
                                            <a href="<?= BASE_URL_ADMIN ?>?act=product-edit&amp;product_id=<?= $productId ?>" class="action-link edit">Sửa</a>
                                            <a href="<?= BASE_URL_ADMIN ?>?act=product-delete&amp;product_id=<?= $productId ?>" class="action-link delete" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">Xóa</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="pagination-foot">
                <div class="pagination-info" id="paginationInfo">Tải danh sách...</div>
                <div class="pagination-container" id="paginationButtons"></div>
            </div>
        <?php else : ?>
            <div class="empty-state">
                Chưa có sản phẩm nào trong gian hàng.
                <?php if (!$isStaffUser) : ?>
                    <br><br><a href="<?= BASE_URL_ADMIN ?>?act=product-create" class="btn-add">+ Thêm sản phẩm đầu tiên</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('productTable');
    if (!table) return;

    const allRows = Array.from(table.querySelectorAll('tbody tr'));
    const searchInput = document.getElementById('productSearch');
    const paginationInfo = document.getElementById('paginationInfo');
    const paginationButtons = document.getElementById('paginationButtons');
    const itemsPerPage = 8;
    let currentPage = 1;
    let filteredRows = [...allRows];

    function renderTable() {
        const totalItems = filteredRows.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / itemsPerPage));
        if (currentPage > totalPages) currentPage = totalPages;
        const startIdx = (currentPage - 1) * itemsPerPage;
        const endIdx = startIdx + itemsPerPage;

        allRows.forEach(row => row.style.display = 'none');
        filteredRows.slice(startIdx, endIdx).forEach(row => row.style.display = '');

        paginationInfo.textContent = totalItems === 0
            ? 'Không tìm thấy sản phẩm phù hợp'
            : `Hiển thị ${startIdx + 1} - ${Math.min(endIdx, totalItems)} trên tổng ${totalItems} sản phẩm`;

        paginationButtons.innerHTML = '';
        if (totalPages <= 1) return;

        const prevBtn = document.createElement('button');
        prevBtn.className = 'page-btn';
        prevBtn.textContent = '‹';
        prevBtn.disabled = currentPage === 1;
        prevBtn.onclick = () => { currentPage--; renderTable(); };
        paginationButtons.appendChild(prevBtn);

        for (let i = 1; i <= totalPages; i++) {
            const btn = document.createElement('button');
            btn.className = 'page-btn' + (i === currentPage ? ' active' : '');
            btn.textContent = i;
            btn.onclick = () => { currentPage = i; renderTable(); };
            paginationButtons.appendChild(btn);
        }

        const nextBtn = document.createElement('button');
        nextBtn.className = 'page-btn';
        nextBtn.textContent = '›';
        nextBtn.disabled = currentPage === totalPages;
        nextBtn.onclick = () => { currentPage++; renderTable(); };
        paginationButtons.appendChild(nextBtn);
    }

    searchInput?.addEventListener('input', function () {
        const term = this.value.trim().toLowerCase();
        filteredRows = allRows.filter(row => row.querySelector('.product-name').textContent.toLowerCase().includes(term));
        currentPage = 1;
        renderTable();
    });

    renderTable();
});
</script>
</body>
</html>
