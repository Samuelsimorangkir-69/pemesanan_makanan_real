<?php
include 'header.php';

if (isset($_POST['update_status'])) {
    $order_id = (int) $_POST['order_id'];
    $status = init_input($_POST['status']);
    $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $order_id]);
    echo "<script>alert('Status pesanan berhasil diupdate!'); window.location='pesanan.php';</script>";
    exit;
}

$orders = $pdo->query("
    SELECT o.*, u.nama, u.email
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.tanggal DESC
")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">Kelola Semua Pesanan</h2>
</div>

<div class="card border-0 shadow-sm p-4 rounded-4">
    <div class="table-responsive">
        <table class="table table-hover datatable align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Alamat</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td class="fw-bold">#<?= $o['id'] ?></td>
                    <td>
                        <div class="fw-bold"><?= htmlspecialchars($o['nama']) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($o['email']) ?></small>
                    </td>
                    <td class="text-primary-custom fw-bold"><?= format_rupiah($o['total_harga']) ?></td>
                    <td><?= htmlspecialchars($o['metode_pembayaran']) ?></td>
                    <td><small><?= htmlspecialchars($o['alamat']) ?></small></td>
                    <td><small><?= date('d M Y H:i', strtotime($o['tanggal'])) ?></small></td>
                    <td><span class="badge <?= status_badge_class($o['status']) ?>"><?= $o['status'] ?></span></td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#detail<?= $o['id'] ?>">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                            <form action="" method="POST" class="d-flex gap-1">
                                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                <select name="status" class="form-select form-select-sm" style="width: auto;">
                                    <option value="Menunggu" <?= $o['status'] === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                    <option value="Diproses" <?= $o['status'] === 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                                    <option value="Dikirim" <?= $o['status'] === 'Dikirim' ? 'selected' : '' ?>>Dikirim</option>
                                    <option value="Selesai" <?= $o['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                    <option value="Dibatalkan" <?= $o['status'] === 'Dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-primary-custom"><i class="fa-solid fa-check"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>

                <?php
                $items = $pdo->prepare("SELECT oi.*, f.nama_makanan FROM order_items oi JOIN foods f ON oi.food_id = f.id WHERE oi.order_id = ?");
                $items->execute([$o['id']]);
                $order_items = $items->fetchAll();
                ?>
                <div class="modal fade" id="detail<?= $o['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Detail Pesanan #<?= $o['id'] ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Pelanggan:</strong> <?= htmlspecialchars($o['nama']) ?><br>
                                        <strong>Email:</strong> <?= htmlspecialchars($o['email']) ?>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Metode Bayar:</strong> <?= htmlspecialchars($o['metode_pembayaran']) ?><br>
                                        <strong>Status:</strong> <span class="badge <?= status_badge_class($o['status']) ?>"><?= $o['status'] ?></span>
                                    </div>
                                </div>
                                <p><strong>Alamat:</strong> <?= htmlspecialchars($o['alamat']) ?></p>
                                <hr>
                                <table class="table table-sm">
                                    <thead><tr><th>Menu</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($order_items as $item): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($item['nama_makanan']) ?></td>
                                            <td><?= $item['qty'] ?></td>
                                            <td><?= format_rupiah($item['harga']) ?></td>
                                            <td><?= format_rupiah($item['harga'] * $item['qty']) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr><th colspan="3" class="text-end">Total:</th><th class="text-primary-custom"><?= format_rupiah($o['total_harga']) ?></th></tr>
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

<?php include 'footer.php'; ?>
