<?php
include 'header.php';

if (isset($_POST['submit_tambah'])) {
    $nama = init_input($_POST['nama_kategori']);
    $stmt = $pdo->prepare("INSERT INTO categories (nama_kategori) VALUES (?)");
    $stmt->execute([$nama]);
    echo "<script>alert('Kategori berhasil ditambahkan!'); window.location='kategori.php';</script>";
    exit;
}

if (isset($_POST['submit_edit'])) {
    $id = (int) $_POST['id'];
    $nama = init_input($_POST['nama_kategori']);
    $stmt = $pdo->prepare("UPDATE categories SET nama_kategori = ? WHERE id = ?");
    $stmt->execute([$nama, $id]);
    echo "<script>alert('Kategori berhasil diupdate!'); window.location='kategori.php';</script>";
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $check = $pdo->prepare("SELECT COUNT(*) FROM foods WHERE kategori_id = ?");
    $check->execute([$id]);
    if ($check->fetchColumn() > 0) {
        echo "<script>alert('Kategori tidak bisa dihapus karena masih digunakan oleh menu!'); window.location='kategori.php';</script>";
        exit;
    }
    $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    echo "<script>alert('Kategori berhasil dihapus!'); window.location='kategori.php';</script>";
    exit;
}

$categories = $pdo->query("SELECT c.*, COUNT(f.id) as jumlah_menu FROM categories c LEFT JOIN foods f ON c.id = f.kategori_id GROUP BY c.id ORDER BY c.id")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">Kelola Kategori</h2>
    <button class="btn btn-primary-custom rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fa-solid fa-plus me-2"></i>Tambah Kategori
    </button>
</div>

<div class="card border-0 shadow-sm p-4 rounded-4">
    <div class="table-responsive">
        <table class="table table-striped datatable align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Menu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?= $cat['id'] ?></td>
                    <td class="fw-bold"><?= htmlspecialchars($cat['nama_kategori']) ?></td>
                    <td><span class="badge bg-light text-dark"><?= $cat['jumlah_menu'] ?> menu</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $cat['id'] ?>">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <a href="kategori.php?delete=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>

                <div class="modal fade" id="modalEdit<?= $cat['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="" method="POST" class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Edit Kategori</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                                <div class="mb-3">
                                    <label>Nama Kategori</label>
                                    <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($cat['nama_kategori']) ?>" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="submit_edit" class="btn btn-primary-custom px-4">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form action="" method="POST" class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kategori Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Makanan Utama" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="submit_tambah" class="btn btn-primary-custom px-4">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
