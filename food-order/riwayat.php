<?php
include 'includes/header.php';
include 'includes/navbar.php';
require_login();

if (!is_customer()) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY tanggal DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>
<div class="container my-5">
    <h3 class="fw-bold mb-4"><i class="fa-solid fa-clock-rotate-left me-2 text-primary-custom"></i>Riwayat Pesanan</h3>

    <?php if (empty($orders)): ?>
    <div class="card border-0 shadow-sm p-5 rounded-4 text-center">
        <i class="fa-solid fa-receipt fa-3x text-muted mb-3"></i>
        <p class="text-muted mb-3">Anda belum pernah memesan.</p>
        <a href="menu.php" class="btn btn-primary-custom rounded-pill px-4">Pesan Sekarang</a>
    </div>
    <?php else: ?>
    <div class="card border-0 shadow-sm p-4 rounded-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th>ID Order</th><th>Tanggal</th><th>Total</th><th>Metode</th><th>Status</th><th>Detail</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                    <tr>
                        <td class="fw-bold">#<?= $o['id'] ?></td>
                        <td><?= date('d M Y H:i', strtotime($o['tanggal'])) ?></td>
                        <td class="fw-bold text-primary-custom"><?= format_rupiah($o['total_harga']) ?></td>
                        <td><?= htmlspecialchars($o['metode_pembayaran']) ?></td>
                        <td><span class="badge <?= status_badge_class($o['status']) ?>"><?= $o['status'] ?></span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detail<?= $o['id'] ?>">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <?php
                    $items = $pdo->prepare("SELECT oi.*, f.nama_makanan FROM order_items oi JOIN foods f ON oi.food_id = f.id WHERE oi.order_id = ?");
                    $items->execute([$o['id']]);
                    $order_items = $items->fetchAll();
                    ?>
                    <div class="modal fade" id="detail<?= $o['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content border-0 rounded-4 shadow">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Detail Pesanan #<?= $o['id'] ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Alamat:</strong> <?= htmlspecialchars($o['alamat']) ?></p>
                                    <p><strong>Status:</strong> <span class="badge <?= status_badge_class($o['status']) ?>"><?= $o['status'] ?></span></p>
                                    <hr>
                                    <table class="table table-sm">
                                        <thead><tr><th>Menu</th><th>Qty</th><th>Subtotal</th></tr></thead>
                                        <tbody>
                                            <?php foreach ($order_items as $item): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($item['nama_makanan']) ?></td>
                                                <td><?= $item['qty'] ?></td>
                                                <td><?= format_rupiah($item['harga'] * $item['qty']) ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr><th colspan="2" class="text-end">Total:</th><th class="text-primary-custom"><?= format_rupiah($o['total_harga']) ?></th></tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
