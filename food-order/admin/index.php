<?php
include 'header.php';

$total_menu = $pdo->query("SELECT COUNT(*) FROM foods")->fetchColumn();
$total_pesanan = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_user = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$total_pendapatan = $pdo->query("SELECT COALESCE(SUM(total_harga), 0) FROM orders WHERE status = 'Selesai'")->fetchColumn();
$pesanan_menunggu = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Menunggu'")->fetchColumn();

$chart_data = $pdo->query("
    SELECT DATE_FORMAT(tanggal, '%b') as bulan, COALESCE(SUM(total_harga), 0) as total
    FROM orders
    WHERE tanggal >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY YEAR(tanggal), MONTH(tanggal)
    ORDER BY YEAR(tanggal), MONTH(tanggal)
")->fetchAll();

$labels = [];
$values = [];
foreach ($chart_data as $row) {
    $labels[] = $row['bulan'];
    $values[] = (float) $row['total'];
}
if (empty($labels)) {
    $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
    $values = [0, 0, 0, 0, 0, 0];
}

$recent_orders = $pdo->query("
    SELECT o.*, u.nama FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.tanggal DESC LIMIT 5
")->fetchAll();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <div>
        <h1 class="h2 fw-bold mb-0">Dashboard Overview</h1>
        <p class="text-muted mb-0">Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</p>
    </div>
    <?php if ($pesanan_menunggu > 0): ?>
    <span class="badge bg-warning text-dark fs-6"><?= $pesanan_menunggu ?> pesanan menunggu</span>
    <?php endif; ?>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card stat-card border-0 shadow-sm p-3 bg-white rounded-3 border-start border-primary border-4">
            <div class="text-muted small">Total Menu</div>
            <div class="h3 fw-bold mb-0"><?= $total_menu ?></div>
            <i class="fa-solid fa-bowl-rice stat-icon text-primary"></i>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card stat-card border-0 shadow-sm p-3 bg-white rounded-3 border-start border-success border-4">
            <div class="text-muted small">Total Pesanan</div>
            <div class="h3 fw-bold mb-0"><?= $total_pesanan ?></div>
            <i class="fa-solid fa-cart-shopping stat-icon text-success"></i>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card stat-card border-0 shadow-sm p-3 bg-white rounded-3 border-start border-info border-4">
            <div class="text-muted small">Total Customer</div>
            <div class="h3 fw-bold mb-0"><?= $total_user ?></div>
            <i class="fa-solid fa-users stat-icon text-info"></i>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card stat-card border-0 shadow-sm p-3 bg-white rounded-3 border-start border-warning border-4">
            <div class="text-muted small">Total Pendapatan</div>
            <div class="h3 fw-bold mb-0"><?= format_rupiah($total_pendapatan) ?></div>
            <i class="fa-solid fa-money-bill-wave stat-icon text-warning"></i>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm p-4 rounded-4">
            <h5 class="fw-bold mb-3">Grafik Penjualan (6 Bulan Terakhir)</h5>
            <canvas id="salesChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
            <h5 class="fw-bold mb-3">Pesanan Terbaru</h5>
            <?php if (empty($recent_orders)): ?>
                <p class="text-muted mb-0">Belum ada pesanan.</p>
            <?php else: ?>
                <?php foreach ($recent_orders as $o): ?>
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                    <div>
                        <div class="fw-bold">#<?= $o['id'] ?> - <?= htmlspecialchars($o['nama']) ?></div>
                        <small class="text-muted"><?= date('d M Y H:i', strtotime($o['tanggal'])) ?></small>
                    </div>
                    <div class="text-end">
                        <div class="text-primary-custom fw-bold"><?= format_rupiah($o['total_harga']) ?></div>
                        <span class="badge <?= status_badge_class($o['status']) ?>"><?= $o['status'] ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Omset (Rupiah)',
            data: <?= json_encode($values) ?>,
            borderColor: '#FF6B35',
            backgroundColor: 'rgba(255, 107, 53, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: value => 'Rp ' + value.toLocaleString('id-ID')
                }
            }
        }
    }
});
</script>

<?php include 'footer.php'; ?>
