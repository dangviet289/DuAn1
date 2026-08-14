<?php
if (empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '?act=login');
    exit;
}

// Defensive defaults to avoid undefined variable notices in view
$totalOrders = $totalOrders ?? 0;
$totalCustomers = $totalCustomers ?? 0;
$totalProducts = $totalProducts ?? 0;
$totalRevenue = $totalRevenue ?? 0;
$productSales = $productSales ?? [];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhân viên · Thống kê</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/staff-stats.css?v=20260806">
</head>
<body>
    <div class="panel">
        <?php require __DIR__ . '/_flash.php'; ?>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>📊 Thống kê tổng quan</h2>
            <a href="<?= BASE_URL ?>?act=staff-dashboard" class="btn btn-outline-secondary">← Quay lại</a>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="stat-card orders">
                    <div class="stat-value"><?= $totalOrders ?></div>
                    <div class="stat-label">Tổng đơn hàng</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card customers">
                    <div class="stat-value"><?= $totalCustomers ?></div>
                    <div class="stat-label">Khách hàng</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card products">
                    <div class="stat-value"><?= $totalProducts ?></div>
                    <div class="stat-label">Sản phẩm</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card revenue">
                    <div class="stat-value"><?= number_format($totalRevenue, 0, ',', '.') ?> đ</div>
                    <div class="stat-label">Doanh thu</div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <form method="post" action="<?= BASE_URL ?>?act=logout" class="d-inline">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button type="submit" class="btn btn-outline-danger">Đăng xuất</button>
            </form>
        </div>
    </div>
    
    <div class="panel mt-4">
        <h3>Thống kê lượt bán theo sản phẩm</h3>
        <canvas id="productSalesChart" width="400" height="300"></canvas>
    </div>
    <div class="panel mt-4">
        <h3>Biểu đồ cột lượt bán (Top sản phẩm)</h3>
        <canvas id="productSalesBarChart" width="800" height="300"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>
    <script>
        (function(){
            const data = <?= json_encode(array_map(function($p){ return ['label'=>$p['name'],'value'=>(int)$p['sold']]; }, $productSales ?? [])); ?>;
            const labels = data.map(d => d.label);
            const values = data.map(d => d.value);

            // If all zeros, show placeholder
            const total = values.reduce((a,b)=>a+b,0);
            // register datalabels plugin
            if (window.Chart && window.ChartDataLabels) {
                Chart.register(ChartDataLabels);
            }

            const ctx = document.getElementById('productSalesChart').getContext('2d');
            const chart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: labels.map((_,i)=>`hsl(${(i*47)%360} 70% 60%)`),
                        borderColor: '#ffffff',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'right' },
                        tooltip: {
                            enabled: true,
                            callbacks: {
                                label: function(ctx) {
                                    const v = ctx.raw || 0;
                                    const pct = total ? (v / total * 100) : 0;
                                    return ctx.label + ': ' + v + ' (' + pct.toFixed(1) + '%)';
                                }
                            }
                        },
                        datalabels: {
                            color: '#fff',
                            formatter: function(value, ctx) {
                                const pct = total ? (value / total * 100) : 0;
                                return pct >= 0.1 ? pct.toFixed(1) + '%' : '';
                            },
                            font: { weight: '600' }
                        }
                    }
                }
            });

            if (total === 0) {
                // show message overlay
                const el = document.createElement('div');
                el.style.position = 'absolute';
                el.style.left = '50%';
                el.style.top = '50%';
                el.style.transform = 'translate(-50%,-50%)';
                el.style.color = '#666';
                el.style.fontSize = '16px';
                el.textContent = 'Chưa có dữ liệu bán hàng.';
                document.querySelector('.panel.mt-4').style.position = 'relative';
                document.querySelector('.panel.mt-4').appendChild(el);
            }
            // Bar chart
            (function(){
                const barCtx = document.getElementById('productSalesBarChart').getContext('2d');
                new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Số lượng đã bán',
                            data: values,
                            backgroundColor: labels.map((_,i)=>`hsl(${(i*47)%360} 70% 60%)`),
                            borderColor: labels.map((_,i)=>`hsl(${(i*47)%360} 60% 40%)`),
                            borderWidth: 1
                        }]
                    },
                    options: {
                        indexAxis: 'x',
                        responsive: true,
                        scales: {
                            x: { ticks: { maxRotation: 45, minRotation: 0 } },
                            y: { beginAtZero: true }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(ctx) {
                                        const v = ctx.raw || 0;
                                        const pct = total ? (v / total * 100) : 0;
                                        return v + ' (' + pct.toFixed(1) + '%)';
                                    }
                                }
                            },
                            datalabels: {
                                anchor: 'end',
                                align: 'end',
                                color: '#000',
                                formatter: function(value) {
                                    const pct = total ? (value / total * 100) : 0;
                                    return value + '\n' + pct.toFixed(1) + '%';
                                }
                            }
                        }
                    }
                });
            })();
        })();
    </script>
</body>
</html>
