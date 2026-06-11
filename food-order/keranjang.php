<?php
include 'includes/header.php';
include 'includes/navbar.php';
require_login();

if (!is_customer()) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM cart_items WHERE id = ?")->execute([(int) $_GET['delete']]);
    header("Location: keranjang.php");
    exit;
}

if (isset($_POST['update_qty'])) {
    $item_id = (int) $_POST['item_id'];
    $qty = max(1, (int) $_POST['qty']);
    $pdo->prepare("UPDATE cart_items SET qty = ? WHERE id = ?")->execute([$qty, $item_id]);
    header("Location: keranjang.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT ci.id as item_id, ci.qty, f.*
    FROM cart_items ci
    JOIN cart c ON ci.cart_id = c.id
    JOIN foods f ON ci.food_id = f.id
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll();
$total = 0;
?>
<div class="container my-5">
    <h3 class="fw-bold mb-4"><i class="fa-solid fa-shopping-cart me-2 text-primary-custom"></i>Keranjang Belanja</h3>
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <?php if (empty($items)): ?>
                    <div class="text-center py-5">
                        <i class="fa-solid fa-cart-shopping fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-3">Keranjang Anda masih kosong.</p>
                        <a href="menu.php" class="btn btn-primary-custom rounded-pill px-4">Lihat Menu</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Total</th><th>Aksi</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item):
                                    $subtotal = $item['harga'] * $item['qty'];
                                    $total += $subtotal;
                                    $img = !empty($item['gambar']) ? 'assets/images/foods/' . $item['gambar'] : 'https://placehold.co/60x60?text=Food';
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="<?= $img ?>" width="50" height="50" class="rounded-3 object-fit-cover" alt="">
                                            <h6 class="mb-0 fw-bold"><?= htmlspecialchars($item['nama_makanan']) ?></h6>
                                        </div>
                                    </td>
                                    <td><?= format_rupiah($item['harga']) ?></td>
                                    <td>
                                        <form action="" method="POST" class="d-flex align-items-center gap-1">
                                            <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">
                                            <input type="number" name="qty" value="<?= $item['qty'] ?>" min="1" max="99" class="form-control form-control-sm" style="width: 70px;">
                                            <button type="submit" name="update_qty" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-sync"></i></button>
                                        </form>
                                    </td>
                                    <td class="fw-bold"><?= format_rupiah($subtotal) ?></td>
                                    <td>
                                        <a href="keranjang.php?delete=<?= $item['item_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus item ini?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 rounded-4 bg-white sticky-sidebar">
                <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                <div class="d-flex justify-content-between mb-2"><span>Subtotal:</span><span><?= format_rupiah($total) ?></span></div>
                <div class="d-flex justify-content-between mb-2"><span>Ongkir:</span><span class="text-success">Gratis</span></div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold">Total:</span>
                    <h4 class="text-primary-custom fw-bold mb-0"><?= format_rupiah($total) ?></h4>
                </div>
                <?php if ($total > 0): ?>
                    <a href="checkout.php" class="btn btn-primary-custom w-100 rounded-pill py-2">
                        <i class="fa-solid fa-credit-card me-2"></i>Lanjut Checkout
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
