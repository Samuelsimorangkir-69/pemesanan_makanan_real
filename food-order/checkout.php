<?php
include 'includes/header.php';
include 'includes/navbar.php';
require_login();

if (!is_customer()) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT ci.*, f.nama_makanan, f.harga
    FROM cart_items ci
    JOIN cart c ON ci.cart_id = c.id
    JOIN foods f ON ci.food_id = f.id
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll();

if (empty($items)) {
    header("Location: keranjang.php");
    exit;
}

$total = 0;
foreach ($items as $i) {
    $total += ($i['harga'] * $i['qty']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alamat = init_input($_POST['alamat']);
    $metode = init_input($_POST['metode_pembayaran']);

    if (empty($alamat)) {
        $error = "Alamat pengiriman wajib diisi!";
    } else {
        try {
            $pdo->beginTransaction();

            $ins = $pdo->prepare("INSERT INTO orders (user_id, total_harga, status, alamat, metode_pembayaran) VALUES (?, ?, 'Menunggu', ?, ?)");
            $ins->execute([$user_id, $total, $alamat, $metode]);
            $order_id = $pdo->lastInsertId();

            foreach ($items as $i) {
                $pdo->prepare("INSERT INTO order_items (order_id, food_id, qty, harga) VALUES (?, ?, ?, ?)")
                    ->execute([$order_id, $i['food_id'], $i['qty'], $i['harga']]);
            }

            $pdo->prepare("DELETE ci FROM cart_items ci JOIN cart c ON ci.cart_id = c.id WHERE c.user_id = ?")->execute([$user_id]);

            $pdo->commit();
            echo "<script>alert('Pesanan #{$order_id} berhasil dibuat!'); window.location='riwayat.php';</script>";
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Gagal membuat pesanan. Silakan coba lagi.";
        }
    }
}
?>
<div class="container my-5">
    <h3 class="fw-bold mb-4"><i class="fa-solid fa-credit-card me-2 text-primary-custom"></i>Checkout</h3>
    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <h5 class="fw-bold mb-3">Informasi Pengiriman</h5>
                <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap Pengiriman</label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan..." required><?= isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : '' ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select" required>
                            <option value="COD">Cash On Delivery (COD)</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="E-Wallet">E-Wallet (Dana/OVO/GoPay)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 rounded-pill py-2 mt-3">
                        <i class="fa-solid fa-check me-2"></i>Konfirmasi Pesanan
                    </button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                <?php foreach ($items as $i): ?>
                <div class="d-flex justify-content-between mb-2">
                    <span><?= htmlspecialchars($i['nama_makanan']) ?> x<?= $i['qty'] ?></span>
                    <span><?= format_rupiah($i['harga'] * $i['qty']) ?></span>
                </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span class="text-primary-custom"><?= format_rupiah($total) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
