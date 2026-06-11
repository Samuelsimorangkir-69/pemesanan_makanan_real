<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<section class="hero-section d-flex align-items-center">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <span class="badge bg-primary-custom mb-3 px-3 py-2 rounded-pill">Pesan Makanan Online #1</span>
                <h1 class="display-4 fw-bold mb-4">Kelezatan Restoran Favorit di Rumah Anda</h1>
                <p class="lead mb-5 text-white-50">Pesan makanan favorit Anda secara online dengan pengiriman super cepat dan higienis.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="menu.php" class="btn btn-primary-custom btn-lg rounded-pill px-4">Pesan Sekarang</a>
                    <a href="#menu-populer" class="btn btn-outline-light btn-lg rounded-pill px-4">Lihat Menu</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-icon">
                    <i class="fa-solid fa-bowl-food text-primary-custom"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container my-5 py-4 bg-white rounded-4 shadow-sm">
    <div class="row text-center">
        <div class="col-md-3 col-6 mb-3 mb-md-0">
            <h3 class="fw-bold text-primary-custom"><?= $pdo->query("SELECT COUNT(*) FROM foods")->fetchColumn() ?>+</h3>
            <p class="text-muted mb-0">Pilihan Menu</p>
        </div>
        <div class="col-md-3 col-6 mb-3 mb-md-0">
            <h3 class="fw-bold text-primary-custom"><?= $pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn() ?>+</h3>
            <p class="text-muted mb-0">Pelanggan Puas</p>
        </div>
        <div class="col-md-3 col-6">
            <h3 class="fw-bold text-primary-custom">24/7</h3>
            <p class="text-muted mb-0">Layanan Antar</p>
        </div>
        <div class="col-md-3 col-6">
            <h3 class="fw-bold text-primary-custom">99%</h3>
            <p class="text-muted mb-0">Rating Kepuasan</p>
        </div>
    </div>
</section>

<section class="container my-5">
    <div class="row text-center mb-5">
        <div class="col-md-4 mb-4">
            <div class="feature-box p-4">
                <i class="fa-solid fa-motorcycle fa-2x text-primary-custom mb-3"></i>
                <h5 class="fw-bold">Pengiriman Cepat</h5>
                <p class="text-muted small">Pesanan sampai dalam 30 menit ke lokasi Anda</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="feature-box p-4">
                <i class="fa-solid fa-shield-halved fa-2x text-primary-custom mb-3"></i>
                <h5 class="fw-bold">Higienis & Aman</h5>
                <p class="text-muted small">Diproses dengan standar kebersihan tinggi</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="feature-box p-4">
                <i class="fa-solid fa-tags fa-2x text-primary-custom mb-3"></i>
                <h5 class="fw-bold">Harga Terjangkau</h5>
                <p class="text-muted small">Menu lezat dengan harga bersahabat</p>
            </div>
        </div>
    </div>
</section>

<section id="menu-populer" class="container my-5 pb-5">
    <h2 class="text-center mb-5 fw-bold">Menu Populer <span class="text-primary-custom">Minggu Ini</span></h2>
    <div class="row">
        <?php
        $stmt = $pdo->query("SELECT f.*, c.nama_kategori FROM foods f LEFT JOIN categories c ON f.kategori_id = c.id ORDER BY f.id DESC LIMIT 4");
        $has_menu = false;
        while ($row = $stmt->fetch()):
            $has_menu = true;
            $gambar_path = !empty($row['gambar']) ? 'assets/images/foods/' . $row['gambar'] : 'https://placehold.co/600x400/FF6B35/FFFFFF?text=' . urlencode($row['nama_makanan']);
        ?>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card food-card h-100">
                <img src="<?= $gambar_path ?>" class="card-img-top" alt="<?= htmlspecialchars($row['nama_makanan']) ?>">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-light text-dark mb-2 align-self-start"><?= htmlspecialchars($row['nama_kategori']) ?></span>
                    <h5 class="card-title fw-bold text-truncate"><?= htmlspecialchars($row['nama_makanan']) ?></h5>
                    <p class="card-text text-muted small text-truncate"><?= htmlspecialchars($row['deskripsi']) ?></p>
                    <div class="text-warning mb-3">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        <span class="text-muted small">(5.0)</span>
                    </div>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <h5 class="text-primary-custom fw-bold mb-0"><?= format_rupiah($row['harga']) ?></h5>
                        <a href="menu.php" class="btn btn-primary-custom btn-sm rounded-circle"><i class="fa-solid fa-plus"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
        <?php if (!$has_menu): ?>
        <div class="col-12 text-center text-muted py-4">
            <p>Belum ada menu. Admin dapat menambahkan menu melalui panel admin.</p>
        </div>
        <?php endif; ?>
    </div>
    <div class="text-center mt-4">
        <a href="menu.php" class="btn btn-outline-dark rounded-pill px-5">Lihat Semua Menu</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
