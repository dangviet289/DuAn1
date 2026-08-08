<?php
$isStaffUser = isStaff();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Quản lý sản phẩm</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin-products-list.css?v=20260806">
</head>

<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-word">VietPhone</span>
            </div>
            <nav>
                <a href="<?= BASE_URL_ADMIN ?>?act=product-list" class="active">🧺 Sản phẩm</a>
                <a href="<?= BASE_URL_ADMIN ?>banners.php?act=list">🖼️ Banner</a>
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
                    <h1>Quản lý sản phẩm</h1>
                    <p>Theo dõi, chỉnh sửa và bổ sung sản phẩm đang bán trên gian hàng.</p>
                </div>
                <?php if (!$isStaffUser) : ?>
                    <a href="<?= BASE_URL_ADMIN ?>?act=product-create" class="btn-add">
                        + Thêm sản phẩm mới
                    </a>
                <?php else : ?>
                    <div class="btn-add view-only-button">👁️ Chế độ xem</div>
                <?php endif; ?>
            </div>

            <?php if ($isStaffUser) : ?>
                <div class="alert alert-warning staff-warning" role="alert">
                    Tài khoản nhân viên chỉ có thể xem danh sách sản phẩm, không thể tạo hoặc chỉnh sửa dữ liệu.
                </div>
            <?php endif; ?>

            <?php
            
                $totalProducts = !empty($products) ? count($products) : 0;
                $typeCount = 0;
                if (!empty($products)) {
                    $types = [];
                    foreach ($products as $p) {
                        $types[$p['type'] ?? ''] = true;
                    }
                    $typeCount = count($types);
                }
            ?>

            <div class="stat-row">
                <div class="stat-crate green-accent">
                    <div class="stat-label">Tổng sản phẩm</div>
                    <div class="stat-value"><?= $totalProducts ?></div>
                </div>
                <div class="stat-crate papaya-accent">
                    <div class="stat-label">Loại sản phẩm</div>
                    <div class="stat-value"><?= $typeCount ?></div>
                </div>
                <div class="stat-crate">
                    <div class="stat-label">Cập nhật gần nhất</div>
                    <div class="stat-value stat-value-date"><?= date('d/m/Y') ?></div>
                </div>
            </div>

            <div class="card-panel">
                <div class="card-panel-head">
                    <h2>Danh sách sản phẩm</h2>
                    <div class="search-box">
                        <span class="icon">🔍</span>
                        <input type="text" id="productSearch" placeholder="Tìm theo tên sản phẩm...">
                    </div>
                </div>

                <?php if (!empty($products)) : ?>
                    <div class="table-responsive">
                        <table class="product-table" id="productTable">
                            <thead>
                                <tr>
                                    <th>Mã SP</th><th>Tên sản phẩm</th><th>Loại</th><th>Ảnh</th><th>Giá từ</th><th>Tổng tồn kho</th><th>Mô tả</th><th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product) : ?>
                                    <?php $productId = (int) ($product['product_id'] ?? $product['id'] ?? 0); ?>
                                    <tr>
                                        <td class="product-id">#<?= $productId ?></td>
                                        <td class="product-name"><?= htmlspecialchars($product['name'] ?? '') ?></td>
                                        <td><span class="type-badge"><?= htmlspecialchars($product['type'] ?? '') ?></span></td>
                                        <td>
                                            <?php if (!empty($product['thumbnail'])) : ?>
                                                <img src="<?= htmlspecialchars($product['thumbnail']) ?>" alt="<?= htmlspecialchars($product['name'] ?? '') ?>" class="product-thumb">
                                            <?php else : ?>
                                                <div class="placeholder-thumb">No image</div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="product-price"><?= number_format((float) ($product['price'] ?? 0), 0, ',', '.') ?>₫</td>
                                        <td><span class="type-badge"><?= (int) ($product['stock'] ?? 0) ?> sản phẩm</span></td>
                                        <td><div class="product-desc"><?= htmlspecialchars($product['description'] ?? '') ?></div></td>
                                        <td>
                                            <div class="row-actions">
                                                <a href="<?= BASE_URL ?>?act=product-detail&amp;slug=<?= urlencode($product['slug'] ?? '') ?>"
                                                   class="action-view">👁️ Xem</a>
                                                <a href="<?= BASE_URL_ADMIN ?>?act=product-edit&product_id=<?= $product['product_id'] ?>"
                                                   class="action-edit">✏️ Sửa</a>
                                                <a href="<?= BASE_URL_ADMIN ?>?act=product-delete&product_id=<?= $product['product_id'] ?>"
                                                   class="action-delete"
                                                   onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">🗑️ Xóa</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-panel-foot" id="paginationFoot">
                        <div class="pagination-info" id="paginationInfo">Tải danh sách...</div>
                        <div class="pagination-container" id="paginationButtons"></div>
                    </div>
                <?php else : ?>
                    <div class="empty-state">
                        <div class="stamp">🧺</div>
                        <p>Chưa có sản phẩm nào trong gian hàng.</p>
                        <?php if (!$isStaffUser) : ?>
                            <a href="<?= BASE_URL_ADMIN ?>?act=product-create" class="btn-add">+ Thêm sản phẩm đầu tiên</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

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
                if (currentPage < 1) currentPage = 1;

                const startIdx = (currentPage - 1) * itemsPerPage;
                const endIdx = startIdx + itemsPerPage;

                allRows.forEach(row => row.style.display = 'none');

                const currentRows = filteredRows.slice(startIdx, endIdx);
                currentRows.forEach(row => row.style.display = '');

                if (totalItems === 0) {
                    paginationInfo.textContent = 'Không tìm thấy sản phẩm phù hợp';
                } else {
                    const from = startIdx + 1;
                    const to = Math.min(endIdx, totalItems);
                    paginationInfo.textContent = `Hiển thị ${from} - ${to} trên tổng ${totalItems} sản phẩm`;
                }

                paginationButtons.innerHTML = '';
                if (totalPages <= 1) return;

                const prevBtn = document.createElement('button');
                prevBtn.className = 'page-btn';
                prevBtn.innerHTML = '‹';
                prevBtn.disabled = currentPage === 1;
                prevBtn.onclick = () => { currentPage--; renderTable(); };
                paginationButtons.appendChild(prevBtn);

                for (let i = 1; i <= totalPages; i++) {
                    const btn = document.createElement('button');
                    btn.className = `page-btn ${i === currentPage ? 'active' : ''}`;
                    btn.textContent = i;
                    btn.onclick = () => { currentPage = i; renderTable(); };
                    paginationButtons.appendChild(btn);
                }

                const nextBtn = document.createElement('button');
                nextBtn.className = 'page-btn';
                nextBtn.innerHTML = '›';
                nextBtn.disabled = currentPage === totalPages;
                nextBtn.onclick = () => { currentPage++; renderTable(); };
                paginationButtons.appendChild(nextBtn);
            }

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    const term = this.value.trim().toLowerCase();
                    filteredRows = allRows.filter(row => {
                        const name = row.querySelector('.product-name').textContent.toLowerCase();
                        return name.includes(term);
                    });
                    currentPage = 1;
                    renderTable();
                });
            }

            renderTable();
        });
    </script>
</body>

</html>
