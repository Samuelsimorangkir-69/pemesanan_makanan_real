<?php
include 'header.php';

if (isset($_POST['submit_tambah'])) {
    $nama = init_input($_POST['nama_makanan']);
    $kategori_id = (int) $_POST['kategori_id'];
    $harga = (float) $_POST['harga'];
    $deskripsi = init_input($_POST['deskripsi']);

    $upload = upload_food_image($_FILES['gambar']);
    if ($upload === false) {
        echo "<script>alert('Format gambar tidak valid atau ukuran terlalu besar (max 2MB)!'); window.location='menu.php';</script>";
        exit;
    }
    $safe_name = $upload ?? '';

    $stmt = $pdo->prepare("INSERT INTO foods (kategori_id, nama_makanan, harga, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$kategori_id, $nama, $harga, $deskripsi, $safe_name]);
    echo "<script>alert('Menu berhasil ditambahkan!'); window.location='menu.php';</script>";
    exit;
}

if (isset($_POST['submit_edit'])) {
    $id = (int) $_POST['id'];
    $nama = init_input($_POST['nama_makanan']);
    $kategori_id = (int) $_POST['kategori_id'];
    $harga = (float) $_POST['harga'];
    $deskripsi = init_input($_POST['deskripsi']);

    $old = $pdo->prepare("SELECT gambar FROM foods WHERE id = ?");
    $old->execute([$id]);
    $old_data = $old->fetch();
    $safe_name = $old_data['gambar'];

    if (!empty($_FILES['gambar']['name'])) {
        $upload = upload_food_image($_FILES['gambar']);
        if ($upload === false) {
            echo "<script>alert('Format gambar tidak valid atau ukuran terlalu besar (max 2MB)!'); window.location='menu.php';</script>";
            exit;
        }
        if ($upload && !empty($old_data['gambar'])) {
            $old_path = __DIR__ . '/../assets/images/foods/' . $old_data['gambar'];
            if (file_exists($old_path)) unlink($old_path);
        }
        $safe_name = $upload ?? $safe_name;
    }

    $stmt = $pdo->prepare("UPDATE foods SET kategori_id = ?, nama_makanan = ?, harga = ?, deskripsi = ?, gambar = ? WHERE id = ?");
    $stmt->execute([$kategori_id, $nama, $harga, $deskripsi, $safe_name, $id]);
    echo "<script>alert('Menu berhasil diupdate!'); window.location='menu.php';</script>";
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $old = $pdo->prepare("SELECT gambar FROM foods WHERE id = ?");
    $old->execute([$id]);
    $old_data = $old->fetch();
    if (!empty($old_data['gambar'])) {
        $old_path = __DIR__ . '/../assets/images/foods/' . $old_data['gambar'];
        if (file_exists($old_path)) unlink($old_path);
    }
    $pdo->prepare("DELETE FROM foods WHERE id = ?")->execute([$id]);
    echo "<script>alert('Menu dihapus!'); window.location='menu.php';</script>";
    exit;
}

$foods = $pdo->query("SELECT f.*, c.nama_kategori FROM foods f LEFT JOIN categories c ON f.kategori_id = c.id ORDER BY f.id DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY nama_kategori")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">Kelola Menu Makanan</h2>
    <button class="btn btn-primary-custom rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fa-solid fa-plus me-2"></i>Tambah Menu
    </button>
</div>

<div class="card border-0 shadow-sm p-4 rounded-4">
    <div class="table-responsive">
        <table class="table table-striped datatable align-middle">
            <thead>
                <tr><th>Gambar</th><th>Nama Makanan</th><th>Kategori</th><th>Harga</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($foods as $f):
                    $img = !empty($f['gambar']) ? '../assets/images/foods/' . $f['gambar'] : 'https://placehold.co/100x100?text=Food';
                ?>
                <tr>
                    <td><img src="<?= $img ?>" width="60" height="60" class="rounded-3 object-fit-cover" alt=""></td>
                    <td>
                        <div class="fw-bold"><?= htmlspecialchars($f['nama_makanan']) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($f['deskripsi']) ?></small>
                    </td>
                    <td><?= htmlspecialchars($f['nama_kategori']) ?></td>
                    <td><?= format_rupiah($f['harga']) ?></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $f['id'] ?>">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <a href="menu.php?delete=<?= $f['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>

                <div class="modal fade" id="modalEdit<?= $f['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="" method="POST" enctype="multipart/form-data" class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Edit Menu</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?= $f['id'] ?>">
                                <div class="mb-3"><label>Nama Makanan</label><input type="text" name="nama_makanan" class="form-control" value="<?= htmlspecialchars($f['nama_makanan']) ?>" required></div>
                                <div class="mb-3">
                                    <label>Kategori</label>
                                    <select name="kategori_id" class="form-select" required>
                                        <?php foreach ($categories as $c): ?>
                                        <option value="<?= $c['id'] ?>" <?= $c['id'] == $f['kategori_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nama_kategori']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3"><label>Harga (Rupiah)</label><input type="number" name="harga" class="form-control" value="<?= $f['harga'] ?>" required></div>
                                <div class="mb-3"><label>Deskripsi</label><textarea name="deskripsi" class="form-control" rows="2"><?= htmlspecialchars($f['deskripsi']) ?></textarea></div>
                                <div class="mb-3"><label>Ganti Foto <small class="text-muted">(opsional)</small></label><input type="file" name="gambar" class="form-control" accept="image/*"></div>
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
        <form action="" method="POST" enctype="multipart/form-data" class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Menu Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3"><label>Nama Makanan</label><input type="text" name="nama_makanan" class="form-control" required></div>
                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3"><label>Harga (Rupiah)</label><input type="number" name="harga" class="form-control" required></div>
                <div class="mb-3"><label>Deskripsi Singkat</label><textarea name="deskripsi" class="form-control" rows="2"></textarea></div>
                <div class="mb-3"><label>Upload Foto Menu</label><input type="file" name="gambar" class="form-control" accept="image/*"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="submit_tambah" class="btn btn-primary-custom px-4">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
