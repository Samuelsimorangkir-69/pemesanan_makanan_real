<?php
include 'includes/header.php';
include 'includes/navbar.php';

if (isset($_POST['add_to_cart'])) {
    if (!is_logged_in()) {
        echo "<script>alert('Silakan login terlebih dahulu!'); window.location='login.php';</script>";
        exit;
    }
    if (!is_customer()) {
        echo "<script>alert('Hanya customer yang bisa memesan!'); window.location='menu.php';</script>";
        exit;
    }

    $food_id = (int) $_POST['food_id'];
    $cart_id = get_cart_id($pdo, $_SESSION['user_id']);

    $check_item = $pdo->prepare("SELECT id, qty FROM cart_items WHERE cart_id = ? AND food_id = ?");
    $check_item->execute([$cart_id, $food_id]);
    $item = $check_item->fetch();

    if ($item) {
        $pdo->prepare("UPDATE cart_items SET qty = qty + 1 WHERE id = ?")->execute([$item['id']]);
    } else {
        $pdo->prepare("INSERT INTO cart_items (cart_id, food_id, qty) VALUES (?, ?, 1)")->execute([$cart_id, $food_id]);
    }
    echo "<script>alert('Berhasil ditambahkan ke keranjang!'); window.location='menu.php';</script>";
    exit;
}

$search = isset($_GET['search']) ? '%' . init_input($_GET['search']) . '%' : '%';
$category_filter = isset($_GET['category']) ? (int) $_GET['category'] : 0;

$query = "SELECT f.*, c.nama_kategori FROM foods f JOIN categories c ON f.kategori_id = c.id WHERE f.nama_makanan LIKE ?";
$params = [$search];

if ($category_filter) {
    $query .= " AND f.kategori_id = ?";
    $params[] = $category_filter;
}
$query .= " ORDER BY f.id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$foods = $stmt->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY nama_kategori")->fetchAll();
?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm p-3 rounded-3 sticky-sidebar">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-filter me-2"></i>Kategori</h5>
                <div class="list-group list-group-flush">
                    <a href="menu.php" class="list-group-item list-group-item-action rounded-3 mb-1 <?= !$category_filter ? 'active bg-primary-custom border-0' : '' ?>">Semua Menu</a>
                    <?php foreach ($categories as $c): ?>
                    <a href="menu.php?category=<?= $c['id'] ?>" class="list-group-item list-group-item-action rounded-3 mb-1 <?= $category_filter == $c['id'] ? 'active bg-primary-custom border-0' : '' ?>">
                        <?= htmlspecialchars($c['nama_kategori']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <form action="" method="GET" class="mb-4">
                <div class="input-group">
                    <?php if ($category_filter): ?><input type="hidden" name="category" value="<?= $category_filter ?>"><?php endif; ?>
                    <input type="text" name="search" class="form-control rounded-start-pill" placeholder="Mau makan apa hari ini?" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                    <button type="submit" class="btn btn-primary-custom rounded-end-pill px-4"><i class="fa-solid fa-search me-1"></i>Cari</button>
                </div>
            </form>

            <?php if (empty($foods)): ?>
                <div class="text-center py-5">
                    <i class="fa-solid fa-bowl-food fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Menu tidak ditemukan.</p>
                </div>
            <?php else: ?>
            <div class="row">
                <?php foreach ($foods as $row):
                    $gambar_path = !empty($row['gambar']) ? 'assets/images/foods/' . $row['gambar'] : 'https://placehold.co/600x400/FF6B35/FFFFFF?text=' . urlencode($row['nama_makanan']);
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card food-card h-100">
                        <img src="<?= $gambar_path ?>" class="card-img-top" alt="<?= htmlspecialchars($row['nama_makanan']) ?>">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-light text-dark mb-2 align-self-start"><?= htmlspecialchars($row['nama_kategori']) ?></span>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($row['nama_makanan']) ?></h5>
                            <p class="text-muted small flex-grow-1"><?= htmlspecialchars($row['deskripsi']) ?></p>
                            <div class="mt-auto">
                                <h5 class="text-primary-custom fw-bold mb-3"><?= format_rupiah($row['harga']) ?></h5>
                                <form action="" method="POST">
                                    <input type="hidden" name="food_id" value="<?= $row['id'] ?>">
                                    <button type="submit" name="add_to_cart" class="btn btn-primary-custom w-100 rounded-pill">
                                        <i class="fa-solid fa-basket-shopping me-2"></i>Tambah Keranjang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
